/* Optional helper for /learn pages: builds the table of contents and adds copy buttons. */
(function () {
  var article = document.querySelector('article');
  if (!article) return;

  var heads = article.querySelectorAll('h2[id]');
  var toc = document.getElementById('toc');
  if (toc && heads.length > 2) {
    var ol = toc.querySelector('ol');
    heads.forEach(function (h) {
      var li = document.createElement('li');
      var a = document.createElement('a');
      a.href = '#' + h.id; a.textContent = h.textContent;
      li.appendChild(a); ol.appendChild(li);
    });
    toc.hidden = false;
    document.querySelector('.l-wrap').classList.add('has-toc');
    if ('IntersectionObserver' in window) {
      var links = toc.querySelectorAll('a');
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) {
            links.forEach(function (l) { l.classList.toggle('on', l.getAttribute('href') === '#' + e.target.id); });
          }
        });
      }, { rootMargin: '0px 0px -70% 0px' });
      heads.forEach(function (h) { io.observe(h); });
    }
  }

  article.querySelectorAll('pre').forEach(function (pre) {
    var b = document.createElement('button');
    b.type = 'button'; b.className = 'copy'; b.textContent = 'Copy';
    b.setAttribute('aria-label', 'Copy code');
    b.addEventListener('click', function () {
      var text = pre.querySelector('code') ? pre.querySelector('code').innerText : pre.innerText;
      var done = function () { b.textContent = 'Copied'; setTimeout(function () { b.textContent = 'Copy'; }, 1500); };
      if (navigator.clipboard) navigator.clipboard.writeText(text).then(done, function () {});
    });
    pre.appendChild(b);
  });
})();

/* Step-through diagrams: <figure class="anim"><script type="application/json">{...}</script></figure>
   kind "lanes": actors in columns, one event per step.   kind "flow": a value passing through stages.
   Plays automatically unless the viewer prefers reduced motion; always steppable with the buttons. */
(function () {
  var NS = 'http://www.w3.org/2000/svg';
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  function el(tag, attrs, text) {
    var e = document.createElementNS(NS, tag);
    for (var k in attrs) e.setAttribute(k, attrs[k]);
    if (text != null) e.textContent = text;
    return e;
  }
  document.querySelectorAll('figure.anim').forEach(function (fig) {
    var data = JSON.parse(fig.querySelector('script[type="application/json"]').textContent);
    var svg, setStep, count;

    if (data.kind === 'flow') {
      var n = data.stages.length, colW = 150, W = colW * (n + 1), H = 150;
      svg = el('svg', { viewBox: '0 0 ' + W + ' ' + H, role: 'img', 'aria-label': data.label });
      var startBox = el('g', { class: 'a-node' });
      var nodes = [];
      for (var s = 0; s <= n; s++) {
        var cx = colW * s + colW / 2, g = el('g', { class: 'a-node' });
        g.appendChild(el('rect', { x: cx - 62, y: 22, width: 124, height: 38, rx: 9 }));
        g.appendChild(el('text', { x: cx, y: 46, 'text-anchor': 'middle', class: 'a-code' }, s === 0 ? 'input' : data.stages[s - 1].label));
        svg.appendChild(g); nodes.push(g);
        if (s < n) svg.appendChild(el('path', { d: 'M' + (cx + 64) + ' 41H' + (cx + colW - 66), class: 'a-arrow' }));
      }
      var token = el('g', { class: 'a-token' });
      var tr = el('rect', { x: 0, y: 0, width: 130, height: 30, rx: 15 });
      var tt = el('text', { x: 65, y: 20, 'text-anchor': 'middle', class: 'a-code' }, '');
      token.appendChild(tr); token.appendChild(tt); svg.appendChild(token);
      count = n + 1;
      setStep = function (i) {
        nodes.forEach(function (g, k) { g.classList.toggle('on', k === i); g.classList.toggle('done', k < i); });
        var v = i === 0 ? data.input : data.stages[i - 1].value;
        var w = Math.min(colW - 10, Math.max(70, v.length * 7.4 + 22));
        var cx = colW * i + colW / 2;
        tr.setAttribute('width', w); tr.setAttribute('x', -w / 2 + 65); tt.setAttribute('x', 65);
        tt.textContent = v;
        token.setAttribute('transform', 'translate(' + (cx - 65) + ',88)');
        return i === 0 ? 'The value enters the pipeline: ' + v : data.stages[i - 1].note;
      };
    } else {
      var lanes = data.lanes, L = lanes.length, laneW = 300, rowH = 62, top = 44;
      var Wd = laneW * L, Hd = top + rowH * data.steps.length + 12;
      svg = el('svg', { viewBox: '0 0 ' + Wd + ' ' + Hd, role: 'img', 'aria-label': data.label });
      lanes.forEach(function (name, k) {
        var cx = laneW * k + laneW / 2;
        svg.appendChild(el('line', { x1: cx, y1: 34, x2: cx, y2: Hd - 4, class: 'a-lane' }));
        svg.appendChild(el('text', { x: cx, y: 22, 'text-anchor': 'middle', class: 'a-head' }, name));
      });
      var items = data.steps.map(function (st, k) {
        var cx = laneW * st.lane + laneW / 2, y = top + rowH * k, g = el('g', { class: 'a-step' });
        if (k > 0 && data.steps[k - 1].lane !== st.lane) {
          var px = laneW * data.steps[k - 1].lane + laneW / 2, dir = px < cx ? 1 : -1;
          var y0 = y - rowH + 30, ym = y - 16;
          g.appendChild(el('path', { d: 'M' + px + ' ' + y0 + 'V' + ym + 'H' + cx + 'V' + (y - 2), class: 'a-arrow' }));
          g.appendChild(el('path', { d: 'M' + (cx - 5) + ' ' + (y - 8) + 'L' + cx + ' ' + (y - 1) + 'L' + (cx + 5) + ' ' + (y - 8), class: 'a-arrow' }));
        }
        var w = Math.min(laneW - 8, st.text.length * 7.4 + 24);
        g.appendChild(el('rect', { x: cx - w / 2, y: y, width: w, height: 30, rx: 8 }));
        g.appendChild(el('text', { x: cx, y: y + 20, 'text-anchor': 'middle', class: 'a-code' }, st.text));
        svg.appendChild(g); return g;
      });
      count = items.length;
      setStep = function (i) {
        items.forEach(function (g, k) { g.classList.toggle('shown', k <= i); g.classList.toggle('on', k === i); });
        return data.steps[i].note || data.steps[i].text;
      };
    }

    var box = document.createElement('div'); box.className = 'anim-svg'; box.appendChild(svg); fig.appendChild(box);
    var cap = document.createElement('p'); cap.className = 'anim-cap'; cap.setAttribute('aria-live', 'polite');
    var ctrl = document.createElement('div'); ctrl.className = 'anim-ctrl';
    function btn(label, fn) { var b = document.createElement('button'); b.type = 'button'; b.textContent = label; b.addEventListener('click', fn); ctrl.appendChild(b); return b; }
    var i = 0, timer = null, playBtn;
    function show(k) { i = Math.max(0, Math.min(count - 1, k)); cap.textContent = (i + 1) + '/' + count + '  ' + setStep(i); }
    function stop() { if (timer) { clearInterval(timer); timer = null; } playBtn.textContent = 'Play'; }
    function play() {
      if (timer) { stop(); return; }
      playBtn.textContent = 'Pause';
      if (i >= count - 1) show(0);
      timer = setInterval(function () { if (i >= count - 1) { stop(); } else { show(i + 1); } }, 1700);
    }
    btn('Prev', function () { stop(); show(i - 1); });
    playBtn = btn('Play', play);
    btn('Next', function () { stop(); show(i + 1); });
    btn('Restart', function () { stop(); show(0); });
    fig.appendChild(ctrl); fig.appendChild(cap);
    show(0);
    if (!reduce && 'IntersectionObserver' in window) {
      var seen = new IntersectionObserver(function (es) { if (es[0].isIntersecting) { seen.disconnect(); play(); } }, { threshold: 0.6 });
      seen.observe(fig);
    }
  });
})();
