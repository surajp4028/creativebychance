const pageIntro = document.querySelector('.studio-intro');
if (pageIntro) {
    const finishIntro = () => pageIntro.classList.add('is-ready');
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', finishIntro, {once:true});
    else finishIntro();
    pageIntro.addEventListener('animationend', event => {
        if (event.animationName === 'intro-exit') pageIntro.remove();
    });
}
const motionPreference = matchMedia('(prefers-reduced-motion:reduce)');
const hero = document.querySelector('.hero-scene');
const pageMast = document.querySelector('.studio-mast');
let framePending = false;
function updateScroll() {
    if (scrollY > 68) pageMast?.classList.add('is-compact');
    else if (scrollY < 24) pageMast?.classList.remove('is-compact');
    const distance = document.documentElement.scrollHeight - innerHeight;
    document.documentElement.style.setProperty('--read', String(distance > 0 ? scrollY / distance : 0));
    if (hero && innerWidth > 680 && !motionPreference.matches && scrollY < innerHeight) {
        hero.style.setProperty('--hero-drift', Math.min(scrollY * 0.13, 65) + 'px');
    }
    framePending = false;
}
window.addEventListener('scroll', () => {
    if (!framePending) {
        framePending = true;
        requestAnimationFrame(updateScroll);
    }
}, {passive:true});
updateScroll();
if (!motionPreference.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('enter-stage');
                observer.unobserve(entry.target);
            }
        }
    }, {threshold:0.04});
    document.querySelectorAll('.practice-card,.section-line,.process-grid article,.print-copy,.case-overview,.next-case,.directory-group,.footer-grid nav,.brief').forEach(el => observer.observe(el));
}

function connectDialog(dialog, triggers, closeButton) {
    if (!dialog) return;
    const player = dialog.querySelector('video');
    let opener;
    for (const trigger of triggers) trigger.addEventListener('click', () => {
        opener = trigger;
        dialog.showModal();
        document.documentElement.classList.add('in-dialog');
        if (player) player.play().catch(() => {});
    });
    closeButton?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    dialog.addEventListener('close', () => {
        player?.pause();
        document.documentElement.classList.remove('in-dialog');
        opener?.focus({preventScroll:true});
    });
}
connectDialog(document.querySelector('#studio-reel'),document.querySelectorAll('[data-reel]'),document.querySelector('[data-close-reel]'));
connectDialog(document.querySelector('.image-viewer'),document.querySelectorAll('[data-image-open]'),document.querySelector('[data-close-image]'));
const deck = document.querySelector('.project-deck');
if (deck) {
    const slides = [...deck.children];
    const prev = document.querySelector('[data-prev]');
    const next = document.querySelector('[data-next]');
    function nearest() {
        const left = deck.getBoundingClientRect().left;
        return slides.reduce((best,slide,i) => Math.abs(slide.getBoundingClientRect().left-left) < Math.abs(slides[best].getBoundingClientRect().left-left) ? i : best, 0);
    }
    function move(direction) {
        const target = slides[Math.max(0,Math.min(slides.length-1,nearest()+direction))];
        deck.scrollBy({left:target.getBoundingClientRect().left-deck.getBoundingClientRect().left,behavior:motionPreference.matches?'instant':'smooth'});
    }
    function sync() {
        prev.disabled=nearest()===0;
        next.disabled=nearest()===slides.length-1;
    }
    prev.addEventListener('click',()=>move(-1));
    next.addEventListener('click',()=>move(1));
    deck.addEventListener('scroll',sync,{passive:true});
    deck.addEventListener('keydown',event=>{
        if (event.target===deck && ['ArrowLeft','ArrowRight'].includes(event.key)) {
            event.preventDefault();
            move(event.key==='ArrowLeft'?-1:1);
        }
    });
    sync();
}
document.querySelectorAll('[data-crop]').forEach(button => button.addEventListener('click', () => {
    const positions = {left:'18.75%',center:'0',right:'-18.75%'};
    document.querySelector('.case-crop img').style.transform='translateX('+positions[button.dataset.crop]+')';
    document.querySelectorAll('[data-crop]').forEach(other => other.setAttribute('aria-pressed',String(other===button)));
}));
