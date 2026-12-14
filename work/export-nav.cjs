const fs=require('fs');
const site='http://127.0.0.1:18579/';
(async()=>{
fs.mkdirSync('outputs/preview',{recursive:true});
for(const retired of ['certificates.html','contact.html']){
 if(fs.existsSync('outputs/preview/'+retired))fs.unlinkSync('outputs/preview/'+retired);
}
const img='data:image/jpeg;base64,'+fs.readFileSync('outputs/portfolio/assets/bg-mayon-city.jpg').toString('base64');
for(const page of ['index','about','services','experience','skills','projects','certifications','resume']){
const home=page==='index';
const res=await fetch(site+page+'.php');
const html=await res.text();
if(!res.ok || !html.includes('class="glass"'))throw Error(page);
const offline=html.replace(/<link rel="preload"[^>]+>/g,'')
.replace('src="assets/bg-mayon-city.jpg"','src="'+img+'"')
.replace(/(src|href)="assets\//g,'$1="'+(home?'':'../')+'portfolio/assets/')
.replace(/href="admin\//g,'href="'+site+'admin/')
.replace(/href="(\w+)\.php/g,(_,slug)=>'href="'+(slug==='index'?'../portfolio-preview.html':(home?'preview/':'')+slug+'.html'))
.replace(/<form method="post" action="about\.php"[\s\S]*?<\/form>/,'<a class="pill primary" href="'+site+'about.php#contact">Open live message form →</a>');
if(offline.includes('name="csrf"'))throw Error('Session data present');
fs.writeFileSync(home?'outputs/portfolio-preview.html':'outputs/preview/'+page+'.html',offline);
}
})();
