(function(){
const canvas=document.getElementById('particleCanvas');
const ctx=canvas.getContext('2d');
let particles=[];
const symbols=['★','◆','●','✦','▲','◉','✸','⬟','Ink!','Bold'];
const colors=['#0a0a0a','#3a3a3a','#666666','#aaaaaa','#ffffff'];
function resize(){canvas.width=window.innerWidth;canvas.height=window.innerHeight}
window.addEventListener('resize',resize);resize();
class Particle{
constructor(x,y){
this.x=x;this.y=y;this.size=Math.random()*10+8;
this.text=symbols[Math.floor(Math.random()*symbols.length)];
this.sx=(Math.random()*2.5-1.25);this.sy=(Math.random()*-2-0.5);
this.color=colors[Math.floor(Math.random()*colors.length)];
this.opacity=1;this.rotation=Math.random()*Math.PI*2;this.rotSpeed=(Math.random()-.5)*.15;
}
update(){this.x+=this.sx;this.y+=this.sy;this.opacity=Math.max(0,this.opacity-.035);this.rotation+=this.rotSpeed}
draw(){
if(this.opacity<=0)return;
ctx.save();ctx.translate(this.x,this.y);ctx.rotate(this.rotation);ctx.globalAlpha=this.opacity;
ctx.fillStyle=this.color;ctx.strokeStyle='#0a0a0a';ctx.lineWidth=1.5;
ctx.font=`bold ${this.size}px Outfit,sans-serif`;
ctx.textAlign='center';ctx.textBaseline='middle';
ctx.strokeText(this.text,0,0);ctx.fillText(this.text,0,0);ctx.restore();
}
}
let lastX=0,lastY=0;
window.addEventListener('mousemove',(e)=>{
const dx=e.clientX-lastX,dy=e.clientY-lastY;
if(Math.sqrt(dx*dx+dy*dy)>18){
lastX=e.clientX;lastY=e.clientY;
if(Math.random()<.65)particles.push(new Particle(e.clientX,e.clientY));
}
});
function loop(){
ctx.clearRect(0,0,canvas.width,canvas.height);
for(let i=0;i<particles.length;i++){
particles[i].update();particles[i].draw();
if(particles[i].opacity<=0){particles.splice(i,1);i--;}
}
requestAnimationFrame(loop);
}
loop();

const LABELS={hero:'About',w1:'Experience',w2:'Personal Projects',w3:'Certificates'};
let current='hero';
const NAV_IDS={w1:'nl-1',w2:'nl-2',w3:'nl-3'};
window.switchWin=function(id){
if(id===current)return;
document.getElementById('win-'+current).classList.remove('visible');
const oldTh=document.getElementById('th-'+current);
if(oldTh)oldTh.classList.remove('is-active');
document.querySelectorAll('.nav-links a').forEach(a=>a.classList.remove('active'));
if(NAV_IDS[id])document.getElementById(NAV_IDS[id]).classList.add('active');
current=id;
const win=document.getElementById('win-'+id);
win.classList.remove('visible');void win.offsetWidth;win.classList.add('visible');
const newTh=document.getElementById('th-'+id);
if(newTh)newTh.classList.add('is-active');
document.getElementById('strip-label').textContent=LABELS[id]||id.toUpperCase();
window.scrollTo({top:0,behavior:'instant'});
document.getElementById('content').scrollTop=0;
setTimeout(()=>{win.querySelectorAll('.rev:not(.in)').forEach((el,i)=>{setTimeout(()=>el.classList.add('in'),i*55)})},60);
};

// สคริปต์อัปโหลดรูปยังคงเหลือไว้ให้ในส่วนของ Experience และ Projects เผื่อต้องการใช้งาน
document.querySelectorAll('.pc-img input').forEach(inp=>{
inp.addEventListener('change',function(){
const f=this.files[0];if(!f)return;
const zone=this.closest('.pc-img');
const r=new FileReader();
r.onload=e=>{
let img=zone.querySelector('img');
if(!img){img=document.createElement('img');zone.insertBefore(img,zone.firstChild);}
img.src=e.target.result;img.style.display='block';
const ph=zone.querySelector('.pc-img-ph');if(ph)ph.style.display='none';
};
r.readAsDataURL(f);
});
});

document.getElementById('th-hero').classList.add('is-active');
setTimeout(()=>{
document.getElementById('win-hero').querySelectorAll('.rev').forEach((el,i)=>{
setTimeout(()=>el.classList.add('in'),i*70);
});
},120);
})();