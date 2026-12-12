(() => {
    const mast = document.querySelector('.studio-mast');
    const nav = mast.querySelector('.dock-navigation');
    const menu = mast.querySelector('.dock-menu');
    const triggers = Array.from(nav.querySelectorAll('.dock-trigger'));
    const panelFor = trigger => document.getElementById(trigger.getAttribute('aria-controls'));
    const dock = mast.querySelector('.nav-dock');
    const glider = dock.querySelector('.nav-glider');
    let highlighted = null;
    function highlight(link) {
        highlighted = link;
        if (!link) {
            glider.classList.remove('visible');
            return;
        }
        const target = link.getBoundingClientRect();
        const base = dock.getBoundingClientRect();
        glider.style.setProperty('--gx', (target.left-base.left)+'px');
        glider.style.setProperty('--gy', (target.top-base.top)+'px');
        glider.style.width = target.width+'px';
        glider.style.height = target.height+'px';
        glider.classList.add('visible');
    }
    if ('ResizeObserver' in window) new ResizeObserver(() => {
        if (highlighted) highlight(highlighted);
    }).observe(dock);
    const direct = nav.querySelector('.dock-direct');
    direct.addEventListener('pointerenter', () => { clearTimeout(leaveTimer); openPanel(null); highlight(direct); });
    direct.addEventListener('pointerleave', () => highlight(null));
    function openPanel(selected) {
        highlight(selected);
        if (!selected || selected.getAttribute('aria-controls') !== 'mega-services') {
            mast.querySelector('.practice-browser')?.classList.remove('drilled');
        }
        for (const trigger of triggers) {
            trigger.setAttribute('aria-expanded', String(trigger === selected));
            panelFor(trigger).hidden = trigger !== selected;
        }
    }
    const narrow = matchMedia('(max-width:850px)');
    const hover = matchMedia('(hover:hover) and (pointer:fine)');
    const shade = mast.querySelector('.drawer-shade');
    const close = mast.querySelector('.drawer-close');
    let leaveTimer;
    let drawerOpen = false;
    function mobileMenu(open, restoreFocus = false) {
        clearTimeout(leaveTimer);
        drawerOpen = open;
        menu.setAttribute('aria-expanded', String(open));
        menu.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        nav.classList.toggle('is-open', open);
        document.documentElement.classList.toggle('drawer-open', open);
        shade.hidden = !open;
        for (const el of document.querySelectorAll('main, .press-footer')) el.inert = open;
        if (open) close.focus({preventScroll:true});
        else {
            openPanel(null);
            if (restoreFocus) menu.focus({preventScroll:true});
        }
    }
    menu.addEventListener('click', () => mobileMenu(!drawerOpen));
    close.addEventListener('click', () => mobileMenu(false,true));
    shade.addEventListener('click', () => mobileMenu(false,true));
    triggers.forEach(trigger => {
        const item = trigger.closest('.dock-item');
        item.addEventListener('pointerenter', event => {
            if (narrow.matches || !hover.matches || event.pointerType === 'touch') return;
            clearTimeout(leaveTimer);
            openPanel(trigger);
        });
        item.addEventListener('pointerleave', () => {
            if (narrow.matches || !hover.matches) return;
            leaveTimer = setTimeout(() => {
                if (!panelFor(trigger).contains(document.activeElement)) openPanel(null);
            }, 180);
        });
        trigger.addEventListener('click', event => {
            clearTimeout(leaveTimer);
            const pointerOnDesktop = !narrow.matches && hover.matches && event.detail > 0;
            openPanel(pointerOnDesktop || trigger.getAttribute('aria-expanded') !== 'true' ? trigger : null);
        });
        trigger.addEventListener('keydown', event => {
            if (event.key !== 'ArrowDown') return;
            event.preventDefault();
            openPanel(trigger);
            panelFor(trigger).querySelector('a')?.focus();
        });
    });
    document.addEventListener('pointerdown', event => {
        if (!mast.contains(event.target) && !drawerOpen) openPanel(null);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !mast.contains(event.target) && !drawerOpen) {
            clearTimeout(leaveTimer);
            openPanel(null);
        }
    });
    mast.addEventListener('focusout', event => {
        if (!drawerOpen && event.relatedTarget && !mast.contains(event.relatedTarget)) openPanel(null);
    });
    nav.addEventListener('click', event => {
        if (event.target.closest('a')) mobileMenu(false);
    });
    mast.addEventListener('keydown', event => {
        if (event.key === 'Tab' && drawerOpen) {
            const visible = [...nav.querySelectorAll('a,button')].filter(el => el.getClientRects().length);
            const edge = event.shiftKey ? visible[0] : visible.at(-1);
            if (document.activeElement === edge) {
                event.preventDefault();
                (event.shiftKey ? visible.at(-1) : visible[0]).focus();
            }
        }
        if (event.key !== 'Escape') return;
        clearTimeout(leaveTimer);
        const current = triggers.find(trigger => trigger.getAttribute('aria-expanded') === 'true');
        if (current) {
            openPanel(null);
            current.focus();
        } else if (drawerOpen) mobileMenu(false,true);
    });
    narrow.addEventListener('change', () => mobileMenu(false));

    const practiceBrowser = nav.querySelector('.practice-browser');
    const menuPractices = nav.querySelectorAll('[data-menu-practice]');
    function showMenuPractice(button, drill) {
        for (const item of menuPractices) {
            item.setAttribute('aria-pressed', String(item === button));
            panelFor(item).hidden = item !== button;
        }
        if (drill && narrow.matches) {
            practiceBrowser.classList.add('drilled');
            panelFor(button).querySelector('.practice-back').focus();
        }
    }
    for (const item of menuPractices) {
        item.addEventListener('pointerenter', event => {
            if (!narrow.matches && hover.matches && event.pointerType !== 'touch') showMenuPractice(item,false);
        });
        item.addEventListener('click', () => showMenuPractice(item,true));
        item.addEventListener('keydown', event => {
            if (event.key === 'ArrowRight' && !narrow.matches) {
                event.preventDefault();
                showMenuPractice(item,false);
                panelFor(item).querySelector('.menu-service-list a')?.focus();
            }
        });
    }
    nav.querySelectorAll('.practice-back').forEach(button => button.addEventListener('click', () => {
        practiceBrowser.classList.remove('drilled');
        practiceBrowser.querySelector('[aria-pressed=true]')?.focus();
    }));
    const practices = document.querySelectorAll('[data-practice]');
    const panels = document.querySelectorAll('[data-panel]');
    function selectPractice(selected) {
        for (const link of practices) {
            link.classList.toggle('is-current', link === selected);
            if (link === selected) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        }
        for (const panel of panels) panel.hidden = panel.dataset.panel !== selected.dataset.practice;
    }
    if (practices.length) selectPractice(practices[0]);
    practices.forEach(link => link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        selectPractice(link);
    }));

    document.querySelectorAll('.tool-library').forEach(library => {
        const tools = library.querySelectorAll('[data-tool]');
        const detail = library.querySelector('.tool-readout');
        tools[0]?.setAttribute('aria-pressed','true');
        for (const tool of tools) tool.addEventListener('click', () => {
            tools.forEach(other => other.setAttribute('aria-pressed',String(other===tool)));
            detail.querySelector('strong').textContent = tool.dataset.title;
            detail.querySelector('p').textContent = tool.dataset.tool;
            const link = detail.querySelector('a');
            link.href = tool.dataset.href;
            link.textContent = tool.dataset.service;
            if (!matchMedia('(prefers-reduced-motion:reduce)').matches) detail.animate([{opacity:.55},{opacity:1}],{duration:220});
        });
    });
    const reduce = matchMedia('(prefers-reduced-motion:reduce)');
    const film = document.querySelector('#hero-film');
    if (film) {
        const toggle = document.querySelector('#film-toggle');
        let requested = !reduce.matches && !navigator.connection?.saveData;
        let visible = true;
        function syncFilm() {
            if (!requested || !visible || document.hidden) {
                film.pause();
                return;
            }
            if (!film.hasAttribute('src')) film.src = film.dataset.src;
            film.play().catch(() => {});
        }
        function syncButton() {
            const action = film.paused ? 'Play' : 'Pause';
            toggle.textContent = action;
            toggle.setAttribute('aria-label', action + ' artwork animation');
        }
        toggle.addEventListener('click', () => {
            requested = film.paused;
            syncFilm();
        });
        const choices = document.querySelectorAll('[data-film]');
        choices.forEach(button => button.addEventListener('click', () => {
            if (film.dataset.src === button.dataset.film) return;
            film.pause();
            film.removeAttribute('src');
            film.poster = button.dataset.poster;
            film.dataset.src = button.dataset.film;
            film.load();
            choices.forEach(other => other.setAttribute('aria-pressed', String(other === button)));
            document.getElementById('film-title').textContent = button.dataset.title;
            syncFilm();
        }));
        film.addEventListener('play', syncButton);
        film.addEventListener('pause', syncButton);
        reduce.addEventListener('change', () => {
            requested = !reduce.matches && !navigator.connection?.saveData;
            syncFilm();
        });
        document.addEventListener('visibilitychange', syncFilm);
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(([entry]) => {
                visible = entry.isIntersecting;
                syncFilm();
            }).observe(film);
        } else syncFilm();
    }
    const players = document.querySelectorAll('.screen-card video');
    players.forEach(player => player.addEventListener('play', () => {
        players.forEach(other => { if (other !== player) other.pause(); });
    }));
    if ('IntersectionObserver' in window && !reduce.matches) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('plate-arrived');
                observer.unobserve(entry.target);
            });
        }, {threshold:0.06});
        document.querySelectorAll('.design-wall .work-card,.screen-card,.tool-shelf,.footer-lead,.footer-index nav,.footer-signature,.studio-practice-grid article,.milestone-list details,.production-guide,.tool-directory article,.notes-grid article,.related-grid a,.service-entry,.deliverables>div,.poster-wall>a,.case-inspection,.brief,.lab-sheet,.collection-tabs').forEach(el => observer.observe(el));
    }
    document.querySelectorAll('[data-marquee]').forEach(rail => {
        const button = rail.querySelector('.rail-toggle');
        const scroller = rail.querySelector('.marquee-window');
        let paused = reduce.matches;
        function sync() {
            rail.classList.add('rail-ready');
            rail.classList.toggle('rail-paused', paused);
            button.textContent = paused ? 'Resume scroll' : 'Pause scroll';
            button.setAttribute('aria-pressed', String(paused));
        }
        button.hidden = false;
        sync();
        button.addEventListener('click', () => { paused = !paused; sync(); });
        reduce.addEventListener('change', () => { paused = reduce.matches; sync(); });
        scroller.addEventListener('touchstart', () => { paused = true; sync(); }, {passive:true});
        scroller.addEventListener('keydown', event => {
            if (['ArrowLeft','ArrowRight'].includes(event.key)) { paused = true; sync(); }
        });
    });
    // Keep native disclosure controls and keyboard activation. Animate their actual heights,
    // including close and reversals, without interfering with form controls inside.
    const transitions = new WeakMap();
    function changeDetail(detail, open) {
        const start = detail.getBoundingClientRect().height;
        transitions.get(detail)?.cancel();
        detail.open = true;
        const summary = detail.querySelector('summary');
        const style = getComputedStyle(detail);
        const collapsed = summary.offsetHeight + parseFloat(style.paddingTop) + parseFloat(style.paddingBottom)
            + parseFloat(style.borderTopWidth) + parseFloat(style.borderBottomWidth);
        const end = open ? detail.getBoundingClientRect().height : collapsed;
        detail.dataset.expanding = String(open);
        const animation = detail.animate([{height:start+'px'},{height:end+'px'}], {duration:280,easing:'cubic-bezier(.2,.7,.3,1)'});
        transitions.set(detail,animation);
        animation.onfinish = () => {
            detail.open = open;
            delete detail.dataset.expanding;
            transitions.delete(detail);
        };
    }
    // Move native exclusive groups to JS only when height animation is supported.
    if (Element.prototype.animate) {
        document.querySelectorAll('main details').forEach(detail => {
            if (detail.name) {
                detail.dataset.group = detail.name;
                detail.removeAttribute('name');
            }
            detail.querySelector('summary')?.addEventListener('click', event => {
                event.preventDefault();
                const open = !(detail.dataset.expanding === 'true' || (!detail.dataset.expanding && detail.open));
                const change = (item, value) => {
                    if (!reduce.matches) return changeDetail(item,value);
                    transitions.get(item)?.cancel();
                    delete item.dataset.expanding;
                    item.open = value;
                };
                if (open && detail.dataset.group) {
                    document.querySelectorAll('details[open][data-group]').forEach(other => {
                        if (other !== detail && other.dataset.group === detail.dataset.group) change(other,false);
                    });
                }
                change(detail,open);
            });
        });
    }
})();

(() => {
    document.addEventListener('keydown', event => {
        if (!(event.ctrlKey || event.metaKey) || event.altKey || event.key.toLowerCase() !== 'k') return;
        if (document.querySelector('dialog[open]')) return;
        event.preventDefault();
        const input = document.querySelector('#index-query');
        if (input) input.focus();
        else location.assign('/search#find');
    });
    const form = document.querySelector('.index-form');
    if (form) {
        const input = form.querySelector('[type=search]');
        const output = document.querySelector('#index-results');
        let timer;
        let pending;
        let revision = 0;
        if (location.hash === '#find') input.focus();
        function refresh(delay) {
            clearTimeout(timer);
            pending?.abort();
            const version = ++revision;
            timer = setTimeout(async () => {
                const url = new URL(form.action);
                for (const [key,value] of new FormData(form)) if (value && !(key === 'scope' && value === 'All')) url.searchParams.set(key,value);
                const fragment = new URL(url);
                fragment.searchParams.set('fragment','results');
                pending = new AbortController();
                output.setAttribute('aria-busy','true');
                try {
                    const response = await fetch(fragment,{signal:pending.signal});
                    if (!response.ok) throw new Error('Search unavailable');
                    const html = await response.text();
                    if (version !== revision) return;
                    output.innerHTML = html;
                    history.replaceState(null,'',url);
                } catch(error) {
                    if (error.name !== 'AbortError' && version === revision) location.assign(url);
                } finally {
                    if (version === revision) output.removeAttribute('aria-busy');
                }
            },delay);
        }
        input.addEventListener('input',()=>refresh(160));
        form.addEventListener('change',event=>{if(event.target.type==='radio') refresh(0);});
        form.addEventListener('submit',event=>{event.preventDefault();refresh(0);});
    }
    const stage = document.querySelector('.proof-stage');
    if (stage) {
        stage.querySelector('.surround-choices').hidden = false;
        const choices = stage.querySelectorAll('[data-surround-choice]');
        choices.forEach(choice=>choice.addEventListener('click',()=>{
            stage.dataset.surround=choice.dataset.surroundChoice;
            choices.forEach(other=>other.setAttribute('aria-pressed',String(other===choice)));
        }));
    }
    const remove = document.querySelector('[data-remove-reference]');
    if (remove) {
        remove.hidden=false;
        remove.addEventListener('click',()=>{
            remove.closest('.reference-card').remove();
            document.querySelector('[data-project-reference-art]')?.remove();
            const url = new URL(location.href);
            url.searchParams.delete('project');
            history.replaceState(null,'',url);
            document.querySelector('.brief [name=name]').focus();
        });
    }
    const tool = document.getElementById(decodeSafeHash());
    if (tool?.hasAttribute('data-tool')) tool.click();
    function decodeSafeHash() {
        try { return decodeURIComponent(location.hash.slice(1)); }
        catch { return ''; }
    }
})();

const wall = document.querySelector('.wall-gallery');
if (wall) {
    const track = wall.querySelector('.wall-track');
    const filters = [...wall.querySelectorAll('[data-wall-filter]')];
    const cards = [...track.querySelectorAll('.wall-piece')];
    const controls = wall.querySelector('.wall-controls');
    const status = controls.querySelector('.wall-position');
    const prev = controls.querySelector('[data-wall-prev]');
    const next = controls.querySelector('[data-wall-next]');
    let visible = cards.filter(card => !card.hidden);
    let frame = 0;
    function updateControls() {
        frame = 0;
        if (!visible.length) return;
        const bounds = track.getBoundingClientRect();
        const inView = visible.filter(card => {
            const rect = card.getBoundingClientRect();
            return rect.right > bounds.left + 3 && rect.left < bounds.right - 3;
        });
        const first = visible.indexOf(inView[0]) + 1;
        const last = visible.indexOf(inView.at(-1)) + 1;
        const text = (first === last ? first : first+'–'+last)+' / '+visible.length;
        if (first && status.textContent !== text) status.textContent = text;
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= track.scrollWidth - track.clientWidth - 2;
        controls.hidden = visible.length < 2 || track.scrollWidth <= track.clientWidth + 2;
    }
    function schedule() {
        if (!frame) frame = requestAnimationFrame(updateControls);
    }
    function select(group) {
        for (const card of cards) card.hidden = group !== 'All' && card.dataset.wallCategory !== group;
        visible = cards.filter(card => !card.hidden);
        track.classList.toggle('single-piece', visible.length === 1);
        filters.forEach(link => {
            if (link.dataset.wallFilter === group) link.setAttribute('aria-current','true');
            else link.removeAttribute('aria-current');
        });
        track.scrollLeft = 0;
        updateControls();
    }
    filters.forEach(link => link.addEventListener('click', event => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        select(link.dataset.wallFilter);
        const url = new URL(location.href);
        if (link.dataset.wallFilter === 'All') url.searchParams.delete('wall');
        else url.searchParams.set('wall',link.dataset.wallFilter);
        url.hash='work';
        history.replaceState(null,'',url);
    }));
    function advance(direction) {
        const edge=track.getBoundingClientRect().left;
        const offsets=visible.map(card=>card.getBoundingClientRect().left-edge);
        const delta=direction>0 ? offsets.find(x=>x>2) : offsets.reverse().find(x=>x< -2);
        track.scrollBy({left:delta ?? direction*track.clientWidth, behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'instant':'smooth'});
    }
    prev.addEventListener('click',()=>advance(-1));
    next.addEventListener('click',()=>advance(1));
    track.addEventListener('keydown',event=>{
        if(event.target!==track || !['ArrowLeft','ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        advance(event.key==='ArrowRight'?1:-1);
    });
    track.addEventListener('scroll',schedule,{passive:true});
    if ('ResizeObserver' in window) new ResizeObserver(schedule).observe(track);
    else window.addEventListener('resize',schedule);
    updateControls();
}

const wallViewer = wall?.querySelector('.wall-viewer');
if (wallViewer && typeof wallViewer.showModal === 'function') {
    const artworkLinks = [...wall.querySelectorAll('[data-preview-src]')];
    const preview = wallViewer.querySelector('.wall-view-stage img');
    const unavailable = wallViewer.querySelector('.wall-view-stage p');
    const arrows = [...wallViewer.querySelectorAll('[data-view-step]')];
    let selection = [];
    let position = 0;
    let touchStart = null;

    function showArtwork(index) {
        position = (index + selection.length) % selection.length;
        const link = selection[position];
        const card = link.closest('.wall-piece');
        const title = card.querySelector('h3').textContent;
        wallViewer.querySelector('#wall-view-title').textContent = title;
        wallViewer.querySelector('.wall-view-category').textContent = card.querySelector('small').textContent;
        wallViewer.querySelector('.wall-view-count').textContent = (position + 1) + ' / ' + selection.length;
        wallViewer.querySelector('[data-view-project]').href = link.href;
        wallViewer.querySelector('[data-view-brief]').href = link.dataset.brief;
        arrows.forEach(button => button.hidden = selection.length < 2);
        preview.hidden = false;
        unavailable.hidden = true;
        preview.alt = title;
        preview.src = link.dataset.previewSrc;
    }

    preview.addEventListener('error', () => {
        preview.hidden = true;
        unavailable.hidden = false;
    });
    artworkLinks.forEach(link => {
        link.querySelector('.wall-preview-tag').hidden = false;
        link.setAttribute('aria-haspopup', 'dialog');
        link.setAttribute('aria-label', 'Preview ' + link.querySelector('img').alt);
        link.addEventListener('click', event => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            selection = artworkLinks.filter(item => !item.closest('.wall-piece').hidden);
            showArtwork(selection.indexOf(link));
            wallViewer.showModal();
        });
    });
    arrows.forEach(button => button.addEventListener('click', () => showArtwork(position + Number(button.dataset.viewStep))));
    wallViewer.querySelector('[data-view-close]').addEventListener('click', () => wallViewer.close());
    wallViewer.addEventListener('keydown', event => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key) || selection.length < 2) return;
        event.preventDefault();
        showArtwork(position + (event.key === 'ArrowRight' ? 1 : -1));
    });
    const stage = preview.parentElement;
    stage.addEventListener('touchstart', event => {
        touchStart = event.touches.length === 1 ? event.touches[0] : null;
    }, {passive:true});
    stage.addEventListener('touchcancel', () => { touchStart = null; });
    stage.addEventListener('touchend', event => {
        if (!touchStart || selection.length < 2) return;
        const dx = event.changedTouches[0].clientX - touchStart.clientX;
        const dy = event.changedTouches[0].clientY - touchStart.clientY;
        touchStart = null;
        if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.5) showArtwork(position + (dx < 0 ? 1 : -1));
    }, {passive:true});
}
