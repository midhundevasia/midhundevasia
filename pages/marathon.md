---
layout: page
title: Running
subtitle: Marathon running is my way of pushing boundaries and testing my limits.
permalink: /marathon/
narrow: true
---

{%- assign date_format = site.minima.date_format | default: "%b %-d, %Y" -%}
{%- assign stories = site.categories.running -%}

<div class="list-page">
  {% for post in stories %}
  <a class="list-row" href="{{ post.url }}">
    <span class="list-date">{{ post.date | date: date_format }}</span>
    <span class="list-main">
      <span class="list-title">{{ post.title }}</span>
      {%- if post.excerpt %}<span class="list-desc">{{ post.excerpt | strip_html | strip }}</span>{% endif %}
    </span>
    <span class="list-tag">Read the story →</span>
  </a>
  {% endfor %}
  {% if stories == nil or stories.size == 0 %}<p class="list-foot">No race stories yet.</p>{% endif %}
  <p class="list-foot">More stories behind the stride are on the <a href="/blog">blog</a>.</p>
</div>
