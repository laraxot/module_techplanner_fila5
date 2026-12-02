#!/usr/bin/env node
'use strict';

/**
 * Idempotent TechPlanner roadmap synchronizer.
 * Run only with GITHUB_TOKEN in a trusted dev workflow.
 * Milestones contain issues; discussions are cross-referenced by stable TP-* keys
 * because GitHub cannot natively assign a discussion to a milestone.
 */
const fs = require('node:fs/promises');
const manifestPath = 'bashscripts/github-ops/techplanner-roadmap.json';
const apiRoot = 'https://api.github.com';
const token = process.env.GITHUB_TOKEN || '';
const repo = process.env.GITHUB_REPOSITORY || '';
const ref = process.env.GITHUB_REF || '';
const delay = ms => new Promise(resolve => setTimeout(resolve, ms));
const say = (...args) => console.log(...args);

async function call(path, method = 'GET', body = undefined) {
  const response = await fetch(apiRoot + path, {
    method,
    headers: {
      authorization: 'Bearer ' + token,
      accept: 'application/vnd.github+json',
      'content-type': 'application/json',
      'x-github-api-version': '2022-11-28',
      'user-agent': 'techplanner-roadmap-sync',
      'cache-control': 'no-cache'
    },
    body: body === undefined ? undefined : JSON.stringify(body)
  });
  const result = await response.json().catch(() => ({}));
  if (!response.ok) {
    throw new Error(method + ' ' + path + ' -> HTTP ' + response.status +
      ' ' + JSON.stringify(result).slice(0, 900));
  }
  return result;
}

async function graphql(query, variables) {
  const response = await call('/graphql', 'POST', {query, variables});
  if (response.errors && response.errors.length > 0) {
    throw new Error('GraphQL: ' + JSON.stringify(response.errors).slice(0, 900));
  }
  return response.data;
}

async function pages(route) {
  const items = [];
  for (let page = 1; page <= 30; page++) {
    const joiner = route.includes('?') ? '&' : '?';
    const batch = await call(route + joiner + 'per_page=100&page=' + page);
    if (!Array.isArray(batch)) throw new Error('Expected array for ' + route);
    items.push(...batch);
    if (batch.length < 100) return items;
  }
  throw new Error('Too many pages on ' + route);
}

function issueBody(track, topic, milestone) {
  return [
    '<!-- techplanner-roadmap:' + topic.key + ' -->',
    '# ' + topic.task,
    '',
    '## Scopo',
    track.scope + '.',
    '',
    '## Criteri di accettazione',
    '- [ ] Documentare lo stato attuale del codice e non duplicare comportamenti esistenti.',
    '- [ ] Implementare ' + topic.task.toLowerCase() + ' con ownership nel modulo TechPlanner.',
    '- [ ] Verificare permessi, casi limite e regressioni nel workflow coinvolto.',
    '- [ ] Aggiungere prove Pest e PHPStan realmente eseguite (oppure marcare non eseguito).',
    '- [ ] Aggiornare documentazione owner-local: story BMAD, contracts/ADR quando necessari.',
    '',
    '## Decisione da discutere',
    topic.decision,
    '',
    '## Gate di milestone',
    track.gate + '.',
    '',
    '## Tracciamento',
    '- Milestone: ' + milestone.html_url,
    '- Fonte: docs/roadmap.md e docs/github-ops/00-index.md',
    '- Key stabile: ' + topic.key,
    '- Branch di riferimento: dev; non creare branch separati.'
  ].join('\n');
}

function discussionBody(track, topic, milestone, issueUrl) {
  return [
    '<!-- techplanner-discussion:' + topic.key + ' -->',
    '## Problema decisionale',
    topic.decision,
    '',
    '## Contesto verificabile',
    track.scope + '.',
    '',
    '## Alternative da confrontare',
    '1. Riutilizzare l\'architettura attuale con intervento minimo.',
    '2. Introdurre un contratto o un componente dedicato se necessario.',
    '3. Rinviare la complessita fino a evidenza da utenti reali.',
    '',
    '## Criteri per scegliere',
    '- Compatibilita con Laravel, nwidart, Filament e XotBase.',
    '- Testabilita, privacy, audit, accessibilita e costo di manutenzione.',
    '- Migrazione sicura senza perdita di dati.',
    '',
    '## Riferimenti incrociati',
    '- Milestone obiettivo: ' + milestone.html_url,
    '- Issue di implementazione: ' + issueUrl,
    '- Decisione finale: registrare in docs/adr solo quando architetturale, evitando ADR fittizi.',
    '',
    'Invitare gli interessati a proporre alternative e casi reali prima di decidere.'
  ].join('\n');
}

async function lookupDiscussionData() {
  const query = 'query($owner:String!,$name:String!,$cursor:String) {' +
    ' repository(owner:$owner,name:$name) { id hasDiscussionsEnabled ' +
    'discussionCategories(first:100) { nodes { id name slug } } ' +
    ' discussions(first:100,after:$cursor) {nodes {number title url} pageInfo {hasNextPage endCursor}} } }';
  const [owner, name] = repo.split('/');
  const all = [];
  let cursor = null;
  let info = null;
  for (let p = 0; p < 15; p++) {
    const data = await graphql(query, {owner, name, cursor});
    info = data.repository;
    if (!info) throw new Error('Repository missing from GraphQL response');
    if (!info.hasDiscussionsEnabled) return {...info, existingDiscussions:[]};
    all.push(...info.discussions.nodes);
    if (!info.discussions.pageInfo.hasNextPage) break;
    cursor = info.discussions.pageInfo.endCursor;
  }
  return {...info, existingDiscussions:all};
}

async function main() {
  if (!token) throw new Error('GITHUB_TOKEN is required');
  const raw = await fs.readFile(manifestPath, 'utf8');
  const config = JSON.parse(raw);
  if (repo !== config.repository) throw new Error('Unexpected repository: ' + repo);
  if (ref !== 'refs/heads/dev') throw new Error('Only dev is authorized: ' + ref);
  if (config.tracks.length !== 10 || config.tracks.some(t => t.topics.length !== 10)) {
    throw new Error('Manifest must contain exactly ten tracks with ten topics each');
  }
  const repoData = await call('/repos/' + repo);
  const discussionsEnabled = repoData.has_discussions === true;
  say('Repository:', repo, '| Discussions enabled:', discussionsEnabled);
  const milestones = await pages('/repos/' + repo + '/milestones?state=all');
  const issues = (await pages('/repos/' + repo + '/issues?state=all'))
    .filter(x => !x.pull_request);
  const issueByNumber = new Map(issues.map(x => [x.number, x]));
  const issueByKey = new Map();
  for (const issue of issues) {
    const match = (issue.body || '').match(/<!-- techplanner-roadmap:(TP-[A-Z]+-[0-9]{2}) -->/);
    if (match) issueByKey.set(match[1], issue);
  }
  let createdMilestones = 0, createdIssues = 0, assignedIssues = 0;
  let createdDiscussions = 0;
  const topicLinks = [];
  let discussions = null;

  // Prepare all milestones before creating tickets. Retain the two existing quality milestones.
  const milestoneByTitle = new Map(milestones.map(m => [m.title, m]));
  for (const track of config.tracks) {
    if (!milestoneByTitle.has(track.milestone)) {
      const ms = await call('/repos/' + repo + '/milestones', 'POST', {
        title: track.milestone,
        description: track.description + '. Gate: ' + track.gate +
          '. Obiettivo: almeno 10 issue e 10 discussioni collegate via link.'
      });
      milestoneByTitle.set(track.milestone, ms);
      createdMilestones++;
      say('Milestone creata:', ms.title, ms.html_url);
      await delay(1100);
    }
  }

  for (const track of config.tracks) {
    const ms = milestoneByTitle.get(track.milestone);
    for (const topic of track.topics) {
      let issue = null;
      if (topic.existingIssue !== null) {
        issue = issueByNumber.get(topic.existingIssue);
        if (!issue) throw new Error('Existing issue missing: ' + topic.existingIssue);
      } else {
        issue = issueByKey.get(topic.key);
      }
      if (!issue) {
        issue = await call('/repos/' + repo + '/issues', 'POST', {
          title: '[' + topic.key + '] ' + topic.task,
          body: issueBody(track, topic, ms),
          milestone: ms.number,
          labels: track.id === 'QLT' ? ['ecc-gate'] : ['enhancement', 'track-techplanner']
        });
        issueByKey.set(topic.key, issue);
        issueByNumber.set(issue.number, issue);
        createdIssues++;
        say('Issue creata:', issue.number, topic.key);
        await delay(1100);
      } else if (issue.milestone?.number !== ms.number) {
        issue = await call('/repos/' + repo + '/issues/' + issue.number, 'PATCH', {
          milestone: ms.number
        });
        assignedIssues++;
        say('Issue assegnata:', issue.number, '->', ms.title);
        await delay(1100);
      }
      topicLinks.push({track, topic, ms, issue});
    }
  }

  const coverage = [];
  for (const track of config.tracks) {
    const ms = milestoneByTitle.get(track.milestone);
    const assigned = (await pages('/repos/' + repo + '/issues?state=all&milestone=' +
      ms.number)).filter(x => !x.pull_request);
    // The list endpoint can lag behind successful issue creation by minutes.
    // These ten GitHub write responses are authoritative for this run.
    const confirmed = new Set(topicLinks
      .filter(entry => entry.track.id === track.id && entry.ms.number === ms.number)
      .map(entry => entry.issue.number));
    if (confirmed.size !== 10) throw new Error('Unconfirmed issue links for ' + track.id);
    coverage.push({title:track.milestone,number:ms.number,
      issues:Math.max(assigned.length, confirmed.size),
      indexedIssues:assigned.length});
  }
  // Other workflows may already own additional milestones.
  // Verify ALL milestones in the repository, not just the ten declared tracks.
  const currentMilestones = await pages('/repos/' + repo + '/milestones?state=all');
  const extraMilestones = currentMilestones.filter(
    ms => !config.tracks.some(t => t.milestone === ms.title)
  );
  for (const ms of extraMilestones) {
    const assigned = (await pages('/repos/' + repo + '/issues?state=all&milestone=' +
      ms.number)).filter(x => !x.pull_request);
    coverage.push({title: ms.title, number: ms.number, issues: assigned.length});
  }
  say('Copertura milestone issue:', JSON.stringify(coverage));
  if (coverage.some(x => x.issues < 10)) throw new Error('Milestones with fewer than 10 issues');

  if (discussionsEnabled) {
    discussions = await lookupDiscussionData();
    const category = discussions.discussionCategories.nodes.find(c =>
      c.name.toLowerCase() === 'general') ||
      discussions.discussionCategories.nodes.find(c =>
        c.name.toLowerCase() === 'ideas') ||
      discussions.discussionCategories.nodes.find(c =>
        !/announcement/i.test(c.name));
    if (!category) throw new Error('Create a non-announcement Discussion category in GitHub Settings');
    const existing = new Map();
    for (const d of discussions.existingDiscussions) {
      const match = d.title.match(/^\[(TP-[A-Z0-9]+-[0-9]{2})\]/);
      if (match) existing.set(match[1], d);
    }
    for (const entry of topicLinks) {
      const {track, topic, ms, issue} = entry;
      if (!existing.has(topic.key)) {
        const response = await graphql(
          'mutation($input:CreateDiscussionInput!){createDiscussion(input:$input){discussion{number url title}}}',
          {input:{
            repositoryId:discussions.id,
            categoryId:category.id,
            title:'[' + topic.key + '] ' + topic.decision,
            body:discussionBody(track,topic,ms,issue.html_url)
          }}
        );
        const discussion = response.createDiscussion.discussion;
        createdDiscussions++;
        existing.set(topic.key, discussion);
        say('Discussione creata:', topic.key, discussion.url);
        await delay(1100);
      }
    }
    // For milestones created by a parallel operator, use their actual linked
    // issues as the source for ten additional, grounded design discussions.
    for (const ms of extraMilestones) {
      const assigned = (await pages('/repos/' + repo + '/issues?state=all&milestone=' +
        ms.number)).filter(x => !x.pull_request).sort((a,b) => a.number-b.number);
      if (assigned.length < 10) throw new Error('Insufficient issues for ' + ms.title);
      for (let index = 0; index < 10; index++) {
        const issue = assigned[index];
        const key = 'TP-MS' + ms.number + '-' + String(index+1).padStart(2,'0');
        if (existing.has(key)) continue;
        const body = [
          '<!-- techplanner-discussion:' + key + ' -->',
          '## Decisione da discutere',
          'Come progettare, verificare e prioritizzare: ' + issue.title + '?',
          '',
          '## Problema reale',
          (issue.body || '').slice(0, 3500),
          '',
          '## Alternative',
          '1. Riutilizzare i componenti esistenti senza duplicazioni.',
          '2. Estendere il contratto owner-local solo se i casi limite lo richiedono.',
          '3. Rinviare fino a evidenza di utilizzo.',
          '',
          '## Evidenze richieste',
          'Compatibilita Xot/Filament/nwidart, test Pest/PHPStan, audit GDPR, rollback.',
          '',
          'Milestone: ' + ms.html_url,
          'Issue: ' + issue.html_url,
          'Traccia: ' + key,
        ].join('\n');
        const response = await graphql(
          'mutation($input:CreateDiscussionInput!){createDiscussion(input:$input){discussion{number url title}}}',
          {input:{repositoryId:discussions.id, categoryId:category.id,
            title:'['+key+'] '+issue.title, body}}
        );
        const created = response.createDiscussion.discussion;
        existing.set(key, created);
        createdDiscussions++;
        say('Discussione milestone extra:', key, created.url);
        await delay(1100);
      }
    }
    for (const track of config.tracks) {
      const n = track.topics.filter(topic => existing.has(topic.key)).length;
      if (n < 10) throw new Error('Fewer than 10 discussions for ' + track.id);
      say('Discussioni ' + track.id + ':', n);
    }
    for (const ms of extraMilestones) {
      const n = Array.from({length:10},(_,i) =>
        'TP-MS'+ms.number+'-'+String(i+1).padStart(2,'0'))
        .filter(key => existing.has(key)).length;
      if (n < 10) throw new Error('Fewer than 10 discussions for extra milestone ' + ms.title);
      say('Discussioni extra ' + ms.title + ':', n);
    }
  }

  say('RISULTATO:', JSON.stringify({
    milestones:currentMilestones.length,
    createdMilestones, createdIssues, assignedIssues,
    createdDiscussions, discussionsEnabled
  }));
  if (!discussionsEnabled) {
    console.error('::error::Discussions disabilitate. Aprire Settings > General > Features > Discussions, poi eseguire nuovamente questo workflow. Le milestone e le issue sono già state sincronizzate.');
    process.exitCode = 1;
  }
}
main().catch(error => {
  console.error('::error::' + error.message);
  process.exitCode = 1;
});
