---
layout: page
title: Projects
subtitle: Open-source work and experiments, most recently updated first.
permalink: /projects
description: Open-source projects and experiments by Midhun Devasia, including FineMCP, a Go framework for MCP servers and clients.
narrow: true
---

<div class="list-page">
  {% assign sorted_repos = site.data.github_repos | sort: "updated_at" | reverse %}
  {% for repo in sorted_repos %}
  <a class="list-row" href="/projects/{{ repo.name }}">
    <span class="list-date">{{ repo.updated_at | date: "%b %Y" }}</span>
    <span class="list-main">
      <span class="list-title">{{ repo.name }}</span>
      {% if repo.desc and repo.desc != "" %}<span class="list-desc">{{ repo.desc | strip | truncate: 110 }}</span>{% endif %}
    </span>
    <span class="list-tag">{{ repo.language }}{% if repo.stars > 0 %} · ★ {{ repo.stars }}{% endif %}</span>
  </a>
  {% endfor %}
  <p class="list-foot">More on <a href="https://github.com/{{ site.github_username }}" target="_blank">GitHub</a></p>
</div>
