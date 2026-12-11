const poster = document.querySelector('#poster-canvas');
const ctx = poster.getContext('2d');
const edition = document.querySelector('#edition');
const firstLine = document.querySelector('#line-one');
const secondLine = document.querySelector('#line-two');
const scaleField = document.querySelector('#image-scale');
const exportPoster = document.querySelector('#export-poster');
const statusLine = document.querySelector('#poster-status');
const variants = {
    fold:{art:'print', first:'FOLD', second:'FORM', paper:'#f0ede6', ink:'#211924'},
    after:{art:'prism', first:'AFTER', second:'IMAGE', paper:'#d0b2ee', ink:'#21152a'},
    flux:{art:'motion', first:'IN', second:'MOTION', paper:'#ed834c', ink:'#251710'}
};
const pictures = {};
function renderPoster() {
    const style=variants[edition.value], image=pictures[edition.value];
    ctx.fillStyle=style.paper;
    ctx.fillRect(0,0,1080,1440);
    ctx.fillStyle=style.ink;
    ctx.font='500 31px Geist, sans-serif';
    ctx.fillText(poster.dataset.brand.toUpperCase(),52,84,670);
    ctx.textAlign='right';ctx.fillText('STUDIO EDITIONS',1028,84);ctx.textAlign='left';
    ctx.fillRect(52,112,976,2);
    if (image?.naturalWidth) {
        const scale=Number(scaleField.value)/100;
        const size=Math.min(image.naturalWidth,image.naturalHeight)/scale;
        ctx.drawImage(image,(image.naturalWidth-size)/2,(image.naturalHeight-size*.75)/2,size,size*.75,52,159,976,747);
    }
    ctx.font='600 178px Geist, sans-serif';ctx.fillText(firstLine.value,43,1074,991);
    ctx.font='italic 172px Georgia, serif';ctx.fillText(secondLine.value,43,1260,991);
    ctx.fillRect(52,1328,976,2);ctx.font='400 30px Geist, sans-serif';
    ctx.fillText('Graphic studies',52,1390);ctx.textAlign='right';ctx.fillText('Print / Digital',1028,1390);ctx.textAlign='left';
    exportPoster.disabled=!image?.naturalWidth;
}
for (const [key, style] of Object.entries(variants)) {
    const img=new Image();pictures[key]=img;
    img.onload=renderPoster;
    img.onerror=()=>{statusLine.textContent='The artwork could not be loaded. Reload to retry.';};
    img.src='/assets/art/'+style.art+'.webp';
}
function chooseEdition() {
    const style=variants[edition.value];
    firstLine.value=style.first; secondLine.value=style.second;scaleField.value=100;
    statusLine.textContent='';renderPoster();
}
const initial=new URLSearchParams(location.search).get('edition');
if (Object.hasOwn(variants,initial)) edition.value=initial;
chooseEdition();
edition.addEventListener('change',chooseEdition);
[firstLine,secondLine,scaleField].forEach(control=>control.addEventListener('input',renderPoster));
document.querySelector('#poster-form').addEventListener('submit',event=>event.preventDefault());
document.fonts.ready.then(renderPoster);
exportPoster.addEventListener('click',()=>{
    if (!document.querySelector('#poster-form').reportValidity()) return;
    poster.toBlob(blob=>{
        if (!blob) {statusLine.textContent='The export could not be created.';return;}
        const url=URL.createObjectURL(blob);const link=document.createElement('a');
        link.href=url;link.download='creative-by-chance-'+edition.value+'.png';link.click();
        setTimeout(()=>URL.revokeObjectURL(url),3000);
        statusLine.textContent='Your PNG is ready.';
    },'image/png');
});
