---
layout: page
title: Blog
description: Notes on software, open source, running and cycling by Midhun Devasia.
subtitle: Notes on software, open source and the odd long run.
permalink: /blog
narrow: true
---
{%- assign date_format = site.minima.date_format | default: "%b %-d, %Y" -%}

<div class="list-page">
  {% for post in site.posts %}
  <a class="list-row" href="{{ post.url }}">
    <span class="list-date">{{ post.date | date: date_format }}</span>
    <span class="list-main"><span class="list-title">{{ post.title }}</span></span>
    <span class="list-tag">{{ post.categories | first }}</span>
  </a>
  {% endfor %}
  {% if site.posts.size == 0 %}<p class="list-foot">No posts yet. Check back soon.</p>{% endif %}
  <p class="list-foot">Subscribe <a href="{{ '/feed.xml' | relative_url }}">via RSS</a></p>
</div>
