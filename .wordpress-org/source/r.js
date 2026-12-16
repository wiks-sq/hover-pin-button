const { chromium } = require('/home/queno/moneyops/tools/node_modules/playwright');
(async()=>{const b=await chromium.launch();
for(const [f,w,h,s,out] of [['banner',772,250,1,'banner-772x250.png'],['banner',772,250,2,'banner-1544x500.png'],['icon',256,256,1,'icon-256x256.png'],['icon',256,256,.5,'icon-128x128.png']]){
const p=await (await b.newContext({viewport:{width:w,height:h},deviceScaleFactor:s})).newPage();
await p.goto('file://'+process.cwd()+'/'+f+'.html',{waitUntil:'networkidle'});await p.evaluate(()=>document.fonts.ready);
await p.screenshot({path:out});}
await b.close();})();
