document.addEventListener("DOMContentLoaded", function () {
    const root = document.getElementById("calendarAndEvents");
    const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    fetch("/assets/events/" + year + ".yaml")
        .then(response => response.text())
        .then(yamlText => render(jsyaml.load(yamlText) || []))
        .catch(error => {
            console.error("Error loading events:", error);
            root.innerHTML = '<p class="no-events">Events could not be loaded right now.</p>';
        });

    function render(all) {
        const today = dayjs();
        const events = all
            .filter(e => e.date && e.title)
            .map(e => Object.assign({}, e, { d: dayjs(e.date) }))
            .filter(e => e.d.year() === year)
            .sort((a, b) => a.d.diff(b.d));
        const upcoming = events.find(e => !e.d.isBefore(today, 'day'));

        root.innerHTML = '';
        root.appendChild(createToggle());

        const listPanel = document.createElement('div');
        listPanel.id = 'view-list';
        listPanel.appendChild(createList(events, upcoming, today));
        root.appendChild(listPanel);

        const calPanel = document.createElement('div');
        calPanel.id = 'view-calendar';
        calPanel.hidden = true;
        MONTHS.forEach((name, index) => calPanel.appendChild(createMonth(name, index, events, upcoming, today)));
        root.appendChild(calPanel);

        const buttons = root.querySelectorAll('.view-toggle button');
        function setView(view, remember) {
            listPanel.hidden = view !== 'list';
            calPanel.hidden = view !== 'calendar';
            buttons.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.view === view)));
            if (remember) {
                try { localStorage.setItem('eventsView', view); } catch (e) {}
                history.replaceState(null, '', view === 'calendar' ? '#calendar' : location.pathname + location.search);
            }
        }
        buttons.forEach(b => b.addEventListener('click', () => setView(b.dataset.view, true)));

        let initial = 'list';
        if (location.hash === '#calendar') initial = 'calendar';
        else if (location.hash === '#list') initial = 'list';
        else { try { initial = localStorage.getItem('eventsView') || 'list'; } catch (e) {} }
        setView(initial === 'calendar' ? 'calendar' : 'list', false);
    }

    function createToggle() {
        const wrap = document.createElement('div');
        wrap.className = 'view-toggle';
        wrap.setAttribute('role', 'group');
        wrap.setAttribute('aria-label', 'Choose how to view events');
        wrap.innerHTML =
            '<button type="button" data-view="list" aria-pressed="true"><i class="bi bi-list-ul" aria-hidden="true"></i>List</button>' +
            '<button type="button" data-view="calendar" aria-pressed="false"><i class="bi bi-calendar3" aria-hidden="true"></i>Calendar</button>';
        return wrap;
    }

    // ---------- One event row, shared by the list and the calendar view
    function createRow(event, upcoming, today) {
        const past = event.d.isBefore(today, 'day');
        const isNext = upcoming && event === upcoming;
        const li = document.createElement('li');
        li.className = 'ev-row' + (past ? ' is-past' : '') + (isNext ? ' is-next' : '');

        const site = event.link
            ? '<a class="ev-link" title="Event site" href="' + esc(event.link) + '" target="_blank" rel="noopener" aria-label="Open the website for ' + esc(event.title) + ' (opens in a new tab)"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span class="ev-btn-label">Event site</span></a>'
            : '';
        const story = event.blog
            ? '<a class="ev-story" title="My story" href="' + esc(event.blog) + '" aria-label="Read my story about ' + esc(event.title) + '"><i class="bi bi-journal-text" aria-hidden="true"></i><span class="ev-btn-label">My story</span></a>'
            : '';

        li.innerHTML =
            '<div class="ev-date"><span class="ev-d">' + event.d.date() + '</span><span class="ev-m">' + MONTHS[event.d.month()].slice(0, 3) + '</span></div>' +
            '<div class="ev-body">' +
                '<span class="ev-name">' + esc(event.title) + '</span>' +
                '<span class="ev-meta">' + WEEKDAYS[event.d.day()] + (isNext ? '<b class="ev-badge">Next up</b>' : '') + attendBadge(event, past) + '</span>' +
            '</div>' +
            (site || story ? '<div class="ev-actions">' + site + story + '</div>' : '');
        return li;
    }

    // ---------- List view: every event in date order, grouped by month
    function createList(events, upcoming, today) {
        const container = document.createElement('div');
        container.className = 'ev-list';
        if (events.length === 0) {
            container.innerHTML = '<p class="no-events">No events yet for ' + year + '.</p>';
            return container;
        }

        let currentMonth = -1;
        let ul = null;
        events.forEach(event => {
            const m = event.d.month();
            if (m !== currentMonth) {
                currentMonth = m;
                const h = document.createElement('h3');
                h.className = 'ev-month';
                h.textContent = MONTHS[m];
                container.appendChild(h);
                ul = document.createElement('ul');
                ul.className = 'ev-rows';
                container.appendChild(ul);
            }

            const li = createRow(event, upcoming, today);
            ul.appendChild(li);
        });
        return container;
    }

    // ---------- Calendar view: one grid per month
    function createMonth(name, index, events, upcoming, today) {
        const row = document.createElement('div');
        row.className = 'calender-month';

        const heading = document.createElement('h3');
        heading.className = 'month-name';
        heading.textContent = name;
        row.appendChild(heading);

        const calendarCol = document.createElement('div');
        calendarCol.className = 'cal-col';
        calendarCol.appendChild(createMonthView(index, events, today));
        row.appendChild(calendarCol);

        const eventsCol = document.createElement('div');
        eventsCol.className = 'events-col';
        eventsCol.appendChild(createEventList(index, events, upcoming, today));
        row.appendChild(eventsCol);
        return row;
    }

    function createEventList(month, events, upcoming, today) {
        const monthEvents = events.filter(e => e.d.month() === month);
        const container = document.createElement('div');
        container.className = 'event-container ev-list ev-compact';

        if (monthEvents.length === 0) {
            const none = document.createElement('p');
            none.className = 'no-events';
            none.textContent = 'No events this month';
            container.appendChild(none);
            return container;
        }

        const ul = document.createElement('ul');
        ul.className = 'ev-rows';
        monthEvents.forEach(event => ul.appendChild(createRow(event, upcoming, today)));
        container.appendChild(ul);
        return container;
    }

    function createMonthView(month, events, today) {
        const first = dayjs().year(year).month(month).startOf('month');
        const monthView = document.createElement('ul');
        monthView.className = 'calendar-month';

        ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(n => {
            const cell = document.createElement('li');
            cell.className = 'calendar-day day-name';
            cell.textContent = n;
            monthView.appendChild(cell);
        });

        for (let i = 0; i < first.day(); i++) {
            const empty = document.createElement('li');
            empty.className = 'calendar-day';
            monthView.appendChild(empty);
        }

        for (let day = 1; day <= first.daysInMonth(); day++) {
            const date = first.date(day);
            const cell = document.createElement('li');
            cell.className = 'calendar-day';
            cell.textContent = day;
            const past = today.isAfter(date, 'day');
            if (past) cell.classList.add('faded');
            if (events.some(e => e.d.isSame(date, 'day'))) {
                cell.classList.add('event-marker');
                cell.title = 'Event date';
            }
            monthView.appendChild(cell);
        }
        return monthView;
    }

    // Badge for events I take part in: "I'm attending" while it is ahead, "Attended" once it has passed
    function attendBadge(event, past) {
        const going = event.attending === true || String(event.attending).toLowerCase() === 'yes';
        if (!going) return '';
        return past
            ? '<span class="ev-attend is-attended"><i class="bi bi-check2-circle" aria-hidden="true"></i>Attended</span>'
            : '<span class="ev-attend is-going"><i class="bi bi-person-check" aria-hidden="true"></i>I\u2019m attending</span>';
    }

    function esc(value) {
        return String(value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
});
