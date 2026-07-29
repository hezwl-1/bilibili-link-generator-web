<?php
// Bilibili Schema Link Generator - upload this file to any PHP web hosting.
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>B站跳转链接生成器</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft YaHei",Arial,sans-serif;background:linear-gradient(135deg,#eff8ff,#fff1f5);color:#172033;min-height:100vh}.wrap{max-width:980px;margin:0 auto;padding:28px 14px}.hero{background:#fff;border-radius:24px;padding:26px;box-shadow:0 16px 46px #1d29391a;border:1px solid #e6edf7}.tag{display:inline-block;background:#e7f6ff;color:#0076a8;border-radius:999px;padding:7px 12px;font-weight:800}h1{font-size:34px;margin:14px 0 8px}.desc{color:#667085;line-height:1.7}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:18px}.card{background:white;border:1px solid #e6edf7;border-radius:20px;padding:18px;box-shadow:0 10px 30px #1d293910}label{display:block;font-weight:800;margin:12px 0 7px}input,select,textarea{width:100%;border:1px solid #cfd8e8;border-radius:13px;padding:12px;font-size:15px;outline:none}textarea{min-height:90px}input:focus,select:focus,textarea:focus{border-color:#1677ff;box-shadow:0 0 0 4px #1677ff22}.row{display:grid;grid-template-columns:130px 1fr;gap:10px}button{border:0;border-radius:13px;padding:12px 16px;font-weight:900;cursor:pointer;margin:10px 8px 0 0}.primary{background:#1677ff;color:white}.dark{background:#172033;color:white}.soft{background:#eef4ff;color:#1849a9}.out{word-break:break-all;background:#f3f8ff;border:1px solid #cde4ff;border-radius:14px;padding:14px;line-height:1.7;margin-top:10px}.mini{font-size:13px;color:#667085}.ok{color:#12a150;font-weight:800}.kv{display:grid;grid-template-columns:100px 1fr;gap:8px;background:#f8fafc;border:1px solid #e4e7ec;border-radius:12px;padding:10px;margin-top:8px}.toast{position:fixed;right:18px;bottom:18px;background:#172033;color:#fff;border-radius:12px;padding:12px 16px;opacity:0;transform:translateY(8px);transition:.2s}.toast.show{opacity:1;transform:translateY(0)}@media(max-width:760px){.grid,.row{grid-template-columns:1fr}h1{font-size:28px}}
</style>
</head>
<body>
<div class="wrap">
  <section class="hero">
    <span class="tag">网页版</span>
    <h1>B站 Schema 跳转链接生成器</h1>
    <p class="desc">输入你的自定义域名，自动添加随机尾巴，并生成这种格式：<br><code>https://d.bilibili.com/?schema=bilibili://forward?-Btarget=...</code></p>
  </section>
  <section class="grid">
    <div class="card">
      <div class="row"><label>协议</label><select id="scheme"><option value="http://">http://</option><option value="https://">https://</option></select></div>
      <label>域名/路径</label><input id="domain" value="fne.my" placeholder="例如 fne.my 或 fne.my/path">
      <div class="row"><label>随机模式</label><select id="randomMode"><option value="query">?随机字符串</option><option value="path">/随机字符串</option><option value="param">?r=随机字符串</option><option value="none">不添加</option></select></div>
      <div class="row"><label>随机长度</label><input id="randomLen" type="number" min="4" max="64" value="18"></div>
      <label>完整目标地址</label><input id="target">
      <button class="primary" onclick="rerandom()">生成/重新随机</button><button class="dark" onclick="copyResult()">复制结果</button><button class="soft" onclick="openResult()">打开测试</button>
      <label>生成结果</label><div class="out" id="result"></div><p class="ok" id="msg"></p>
    </div>
    <div class="card">
      <label>反向解析</label><textarea id="parseInput" placeholder="粘贴别人发来的 https://d.bilibili.com/?schema=..."></textarea>
      <button class="soft" onclick="parseLink()">解析真实目标</button>
      <div id="parsed"></div>
      <hr style="border:0;border-top:1px solid #e6edf7;margin:18px 0">
      <p class="mini">真实目标：<code id="liveTarget"></code></p>
      <p class="mini">完全编码目标：<code id="liveEncoded"></code></p>
    </div>
  </section>
</div>
<div id="toast" class="toast">已复制</div>
<script>
const $=id=>document.getElementById(id);
function randomString(len){const chars='abcdefghijklmnopqrstuvwxyz0123456789';const bytes=new Uint8Array(len);crypto.getRandomValues(bytes);return Array.from(bytes,b=>chars[b%chars.length]).join('')}
function baseTarget(){let d=$('domain').value.trim()||'example.com';return /^https?:\/\//i.test(d)?d:$('scheme').value+d.replace(/^\/+/, '')}
function appendRandom(base){const mode=$('randomMode').value;if(mode==='none')return base;const len=Math.max(4,Math.min(64,parseInt($('randomLen').value||'18',10)));const r=randomString(len);if(mode==='path')return base.replace(/\/+$/,'')+'/'+r;if(mode==='param')return base+(base.includes('?')?'&':'?')+'r='+r;return base+(base.includes('?')?'&':'?')+r}
function fullEncode(str){return Array.from(new TextEncoder().encode(str),b=>'%'+b.toString(16).padStart(2,'0')).join('')}function build(target){return 'https://d.bilibili.com/?schema=bilibili://forward?-Btarget='+fullEncode(target)}
function generate(){const target=$('target').value.trim()||appendRandom(baseTarget());$('target').value=target;const link=build(target);$('result').textContent=link;$('liveTarget').textContent=target;$('liveEncoded').textContent=fullEncode(target);$('msg').textContent='已生成';return link}
function rerandom(){$('target').value=appendRandom(baseTarget());generate()}
function copyResult(){navigator.clipboard.writeText(generate()).then(()=>toast()).catch(()=>{const t=document.createElement('textarea');t.value=generate();document.body.appendChild(t);t.select();document.execCommand('copy');t.remove();toast()})}
function openResult(){window.open(generate(),'_blank')}
function toast(){const t=$('toast');t.classList.add('show');setTimeout(()=>t.classList.remove('show'),1200)}
function esc(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function parseLink(){const input=$('parseInput').value.trim();let schema='',target='';try{schema=new URL(input).searchParams.get('schema')||''}catch(e){const m=input.match(/schema=([^&]+)/);schema=m?decodeURIComponent(m[1]):input}const m2=schema.match(/-Btarget=([^&]+)/);if(m2)target=decodeURIComponent(m2[1]);$('parsed').innerHTML='<div class="kv"><b>schema</b><span>'+esc(schema||'未找到')+'</span></div><div class="kv"><b>真实目标</b><span>'+esc(target||'未找到')+'</span></div>'}
['scheme','domain','randomMode','randomLen'].forEach(id=>$(id).addEventListener('input',rerandom));$('target').addEventListener('input',generate);rerandom();
</script>
</body>
</html>