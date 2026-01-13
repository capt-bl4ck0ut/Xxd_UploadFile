<?php
// XXD
function xxd_upload(string $s): string {
    $output = "";
    $ctr = 0;
    foreach(str_split($s, 16) as $v){
        $hex_string = implode(' ', str_split(bin2hex($v), 4));
        $ascii_string = '';
        foreach(str_split($v) as $char){
            $ascii_string .= $char < ' ' || $char > '~' ? '.' : $char;
        }
        $output .= sprintf("%08x: %-40s %-16s\n", $ctr, $hex_string, $ascii_string);
        $ctr += 16;
    }
    return $output;
}

$message = "";

// Upload File
if(isset($_FILES['file-upload'])){
    $upload_dir = 'uploads/' . bin2hex(random_bytes(8));
    $upload_path = $upload_dir . '/' . basename($_FILES['file-upload']['name']);
    mkdir($upload_dir);
    $upload_contents = xxd_upload(file_get_contents($_FILES['file-upload']['tmp_name']));
    if (file_put_contents($upload_path, $upload_contents)){
        $message = 'Your file has been uploaded. Click <a href="' . htmlspecialchars($upload_path) . '">here</a> to view';
    }else{
        $message = "Upload File Failed. Try Again !";
    }
}



// -------------------------------------------------------------------------------------------------------
// Giao diện trang web 
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>VKU Security Lab — Hacker Interface</title>
<meta name="color-scheme" content="dark">
<style>
  :root{
    --bg:#050807; --bg2:#07100d; --panel:#091612; --panel2:#0b1b16;
    --neon:#46ff9a; --neon2:#00ffd0; --accent:#00e0ff;
    --text:#d6f8e5; --muted:#7fb7a0; --bd:#123d30; --br:18px;
    --shadow:0 20px 50px #000a, 0 0 0 1px #0a3329 inset;
    --glow:0 0 12px #46ff9a66, 0 0 28px #00ffd033, 0 0 60px #00ffd022;
  }
  *{box-sizing:border-box}
  html,body{height:100%}
  body{
    margin:0; color:var(--text);
    font:15px/1.65 Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
    background:
      radial-gradient(1200px 800px at 10% -10%, #02271a66, transparent 60%),
      radial-gradient(1200px 800px at 110% 0%, #03203a55, transparent 60%),
      linear-gradient(180deg,var(--bg2),var(--bg));
    overflow-x:hidden;
  }
  /* Matrix rain */
  #matrix{position:fixed; inset:0; z-index:-3; opacity:.16}
  /* Grid glow */
  .gridGlow{
    position:fixed; inset:0; pointer-events:none; z-index:-2;
    background:
      radial-gradient(700px 220px at 120% -10%, #00f5ff22, transparent 60%),
      radial-gradient(700px 220px at -5% 110%, #28ffb622, transparent 60%);
    mix-blend-mode:screen;
  }
  /* Subtle scanlines + vignette */
  body::before{
    content:""; position:fixed; inset:0; pointer-events:none; z-index:1000;
    background:
      radial-gradient(80% 60% at 50% 40%, #0000, #0006 80%),
      repeating-linear-gradient(0deg, #0000, #0000 2px, #0001 3px, #0000 4px);
    mix-blend-mode:soft-light; opacity:.7;
  }

  /* Header */
  header{
    position:sticky; top:0; z-index:20;
    backdrop-filter: blur(8px);
    background:linear-gradient(180deg,#081512f0,#050a0df0);
    border-bottom:1px solid #0e2b22;
  }
  .container{max-width:1200px;margin:0 auto;padding:18px}
  .row{display:flex;align-items:center;gap:16px;justify-content:space-between}
  .brand{display:flex;align-items:center;gap:14px}
  .logo{
    width:54px;height:54px; border-radius:14px; display:grid; place-items:center;
    background: radial-gradient(100% 100% at 30% 20%, #05221a, #081c18);
    border:1px solid #1cff9855; box-shadow: inset 0 0 18px #0a3, var(--glow);
  }
  .logo svg{width:36px;height:36px;filter:drop-shadow(0 0 10px #46ff9a88)}
  .title{font:900 22px/1.1 "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; letter-spacing:.6px; color:#9fffe6}
  .title .blink{animation:blink 1.1s steps(1) infinite; color:#bffff0}
  @keyframes blink{50%{opacity:0}}

  .nav{display:flex;gap:12px}
  .chip{
    padding:8px 12px; border:1px solid #134436; border-radius:999px;
    color:#c9ffe9; background:linear-gradient(180deg,#0a1a16,#07130f); text-decoration:none; font-weight:700;
  }
  .chip:hover{border-color:#1f6b54; box-shadow:0 0 0 3px #1f6b5433}

  /* Hero */
  .hero{padding:54px 18px 28px}
  .heroWrap{
    display:grid; grid-template-columns: 1.2fr .8fr; gap:22px;
  }
  @media (max-width:980px){ .heroWrap{grid-template-columns:1fr; } }
  .card{
    background:linear-gradient(180deg,var(--panel),var(--panel2));
    border:1px solid var(--bd); border-radius:var(--br); padding:22px; box-shadow:var(--shadow);
    position:relative; overflow:hidden;
  }
  h1{margin:0 0 10px; font:900 34px/1.1 "JetBrains Mono", ui-monospace; color:#b7ffe9; text-shadow:0 0 16px #00ffd055}
  .lead{color:#97ceb6; max-width:60ch}
  .ctaRow{display:flex;gap:12px; margin-top:16px; flex-wrap:wrap}
  .btn{
    padding:12px 16px; border-radius:12px; border:1px solid #1d5b48;
    background:linear-gradient(180deg,#0b211b,#081612); color:#e2fff3; text-decoration:none; font-weight:800;
    box-shadow:var(--glow), 0 0 0 1px #133e32 inset;
  }
  .btn:hover{border-color:#2b8a70; box-shadow:0 0 0 3px #2b8a7033, var(--glow)}
  .btn.ghost{background:transparent}

  /* Terminal card */
  .term{
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    color:#bfffea; border-radius:14px; background:#06110e; border:1px solid #113a2e; box-shadow:inset 0 0 0 1px #0a2c22;
  }
  .term .bar{display:flex;gap:8px; padding:10px 12px; border-bottom:1px solid #0f2d25; background:#071713}
  .dot{width:10px;height:10px;border-radius:50%; box-shadow:0 0 10px #00ffd033}
  .d1{background:#2f6c5a}.d2{background:#2a8f77}.d3{background:#28bfa0}
  .term .body{padding:14px; max-height:260px; overflow:auto}
  .cmd{color:#9fffe5}
  .out{color:#8fc9b0}
  .cursor{display:inline-block; width:10px; background:#9fffe5; animation:blink 1.1s steps(1) infinite}

  /* Feature grid */
  .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:22px}
  @media(max-width:980px){.grid{grid-template-columns:1fr}}
  .feat{padding:16px;border:1px solid #124437;border-radius:16px;background:linear-gradient(180deg,#081511,#06110e);box-shadow:var(--shadow)}
  .feat h3{margin:0 0 6px; color:#a7ffe9}
  .feat p{margin:0;color:#90b9a7}

  footer{padding:28px 18px;color:#8cb7a6;display:flex;justify-content:center}
  .sep{opacity:.4; margin:0 8px}
  /* ==== xxd-server form (hacker green) ==== */
.card .container h1 {
  margin: 6px 0 8px;
  font: 900 28px/1.15 "JetBrains Mono", ui-monospace, monospace;
  color: #b7ffe9;
  text-shadow: 0 0 14px #00ffd055;
}

.card .container p {
  color: #8fbfae;
  margin: 0 0 14px;
}

/* Khung form */
.card form {
  display: grid;
  gap: 12px;
  padding: 14px;
  border: 1px dashed #184838;
  border-radius: 14px;
  background: linear-gradient(180deg, #07130f, #07110e);
  box-shadow: inset 0 0 0 1px #0f2f26, 0 12px 28px #0008;
}

/* Ẩn input file mặc định, dùng label như nút chọn file */
#file-upload {
  position: absolute;
  left: -9999px;
  width: 1px;
  height: 1px;
  overflow: hidden;
}

/* Nút label “Select File” */
label[for="file-upload"] {
  display: inline-block;
  width: fit-content;
  padding: 12px 16px;
  border-radius: 12px;
  border: 1px solid #1d5b48;
  background: linear-gradient(180deg, #0b211b, #081612);
  color: #e2fff3;
  font-weight: 800;
  text-decoration: none;
  cursor: pointer;
  user-select: none;
  box-shadow: 0 0 12px #46ff9a33, 0 0 0 1px #133e32 inset;
  transition: box-shadow .18s ease, transform .06s ease, border-color .18s ease;
}

label[for="file-upload"]:hover {
  border-color: #2b8a70;
  box-shadow: 0 0 0 3px #2b8a7033, 0 0 20px #00ffd033, 0 0 0 1px #185544 inset;
}

label[for="file-upload"]:active {
  transform: translateY(1px);
}

/* Nút submit */
#submit-button {
  appearance: none;
  padding: 12px 16px;
  border-radius: 12px;
  border: 1px solid #1c4c3d;
  background: linear-gradient(180deg, #0c1714, #091411);
  color: #dffef1;
  font-weight: 800;
  cursor: pointer;
  box-shadow: 0 0 0 1px #143a30 inset;
  transition: box-shadow .18s ease, border-color .18s ease, transform .06s ease;
}

#submit-button:hover {
  border-color: #2f705e;
  box-shadow: 0 0 0 3px #2f705e33, 0 0 14px #00ffc820, 0 0 0 1px #1a4f41 inset;
}

#submit-button:active {
  transform: translateY(1px);
}

/* Khoảng cách giữa các control */
#file-upload + label + br { display: none; } /* ẩn <br> cũ nếu muốn */
label[for="file-upload"] { margin-right: 10px; }
#submit-button { margin-top: 4px; }

/* Trạng thái & thông báo server (<?= $message ?>) */
.card .container > p:last-child {
  margin-top: 8px;
  padding: 10px 12px;
  border-radius: 10px;
  border: 1px solid #1f5b45;
  background: #081813;
  color: #c9ffea;
  box-shadow: inset 0 0 0 1px #1a4a3a;
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  word-break: break-word;
}

/* Trạng thái focus rõ ràng cho accessibility */
label[for="file-upload"]:focus-visible,
#submit-button:focus-visible {
  outline: none;
  border-color: #37c6a2;
  box-shadow: 0 0 0 3px #37c6a233, 0 0 0 1px #1a584a inset;
}

/* (Tùy chọn) hiệu ứng highlight khi đã chọn file */
body.file-picked label[for="file-upload"] {
  border-color: #2b8a70;
  box-shadow: 0 0 0 3px #2b8a7033, 0 0 18px #00ffd044, 0 0 0 1px #1a4f41 inset;
}
</style>
</head>
<body>
<canvas id="matrix" aria-hidden="true"></canvas>
<div class="gridGlow" aria-hidden="true"></div>

<header>
  <div class="container row">
    <div class="brand">
      <div class="logo" aria-hidden="true">
        <!-- VKU Shield Logo (SVG) -->
        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="VKU Security Lab">
          <path d="M32 6l20 6v16c0 12.5-7.7 23.9-20 28-12.3-4.1-20-15.5-20-28V12l20-6z" fill="#0a1f18" stroke="#27ffb4" stroke-width="2"/>
          <path d="M20 24l6 10 18-18" stroke="#46ff9a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="48" cy="16" r="3" fill="#00ffd0"/>
        </svg>
      </div>
      <div class="title">VKU Security Lab<span class="blink">_</span></div>
    </div>
  </div>
</header>

<main>
  <section class="hero">
    <div class="container heroWrap">
      <div class="card">
            <div class="container">
            <h1>xxd-server</h1>
            <p>Our patented hex technology&trade; allows you to view the binary data of any file. Try it here!</p>
            <form action="/" method="POST" enctype="multipart/form-data">
                <input type="file" id="file-upload" name="file-upload">
                <label for="file-upload">Select File</label>
                <br>
                <input type="submit" id="submit-button" value="Upload">
            </form>
            <?= $message ? '<p>' . $message . '</p>' : ''; ?>
        </div>
      </div>

      <div class="card term">
        <div class="bar"><div class="dot d1"></div><div class="dot d2"></div><div class="dot d3"></div></div>
        <div class="body" id="term">
          <div><span class="cmd">vku@lab</span>:<span style="color:#6ec9b0">~</span>$ echo "Welcome to VKU Security Lab"</div>
          <div class="out">Welcome to VKU Security Lab</div>
          <div><span class="cmd">vku@lab</span>:<span style="color:#6ec9b0">~</span>$ ./run_challenge welcome VSL</div>
          <div class="out">[+] Listening on <span style="color:#9fffe5">VSL</span></div>
          <div class="out">[+] To start the game…</div>
          <div style="margin-top:8px"><span class="cursor">&nbsp;</span></div>
        </div>
      </div>
    </div>
  </section>
</main>

<footer>
  <div>© <span id="y"></span> VKU Security Lab<span class="sep">•</span> Create By VSL</div>
</footer>

<script>
  // Year
  document.getElementById('y').textContent = new Date().getFullYear();

  // Matrix Rain
  const cvs = document.getElementById('matrix'), ctx = cvs.getContext('2d');
  function fit(){ cvs.width = innerWidth; cvs.height = innerHeight; }
  addEventListener('resize', fit); fit();
  const chars = 'アカサタナハマヤラワ0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ$#@*';
  const fs = 16, cols = () => Math.floor(cvs.width / fs);
  let drops = Array.from({length: cols()}, () => Math.random()*cvs.height/fs);
  addEventListener('resize', ()=> drops = Array.from({length: cols()}, () => Math.random()*cvs.height/fs));
  (function draw(){
    ctx.fillStyle = 'rgba(5,8,7,0.08)'; ctx.fillRect(0,0,cvs.width,cvs.height);
    ctx.fillStyle = '#46ff9a'; ctx.font = fs + 'px monospace';
    for(let i=0;i<drops.length;i++){
      const t = chars[Math.floor(Math.random()*chars.length)];
      ctx.fillText(t, i*fs, drops[i]*fs);
      if(drops[i]*fs > cvs.height && Math.random() > 0.975) drops[i]=0; drops[i]++;
    }
    requestAnimationFrame(draw);
  })();

  // Small typewriter effect in terminal
  const term = document.getElementById('term');
  const lines = [
  'tip: Hãy Cùng Khám Phá Thử Thách',
  'tip: Không có hệ thống nào an toàn tuyệt đối – chỉ là chưa bị khai thác',
  'tip: Hacking là nghệ thuật, code là vũ khí',
  'tip: CTF không chỉ là trò chơi – đó là cách bạn luyện não',
  'tip: Đọc mã nguồn giống như đọc tâm trí người viết',
  'tip: Flags không tự xuất hiện – hãy đào sâu hơn!',
  'tip: Một dòng code sai có thể mở cả cánh cửa hệ thống',
  'tip: Thử thất bại 99 lần chỉ để thành công 1 lần cũng đáng',
  'tip: Recon là chìa khóa – không ai hack cái mình không hiểu',
  'tip: Đừng sợ lỗi, log luôn nói sự thật',
  'tip: Nếu thấy mọi thứ bình thường – có thể bạn đang ở sandbox',
  'tip: Đừng copy exploit – hãy hiểu cách nó hoạt động',
  'tip: Tấn công tốt bắt đầu từ phân tích tốt',
  'tip: Trước khi exploit, hãy enumerate',
  'tip: Trong thế giới mạng, thông tin là sức mạnh',
  'tip: Xem source, view request, inspect response',
  'tip: Một hacker giỏi luôn có tinh thần học hỏi không ngừng',
  'tip: Gõ “whoami” không chỉ để biết bạn là ai – mà để nhắc bạn đang trên hành trình nào',
  'tip: Stay stealthy, stay smart, stay ethical',
  'tip: Khi bạn hiểu được lỗi – bạn nắm quyền kiểm soát',
  'tip: Không có flag nào là ẩn mãi mãi',
  'tip: Bí mật nằm trong những thứ tưởng chừng vô hại',
  'tip: Source code không nói dối – chỉ lập trình viên mới nói dối',
  'tip: Thế giới ảo, trí tuệ thật',
  'tip: Không ai sinh ra là hacker, chỉ là họ tò mò hơn người khác',
  'tip: Đôi khi payload mạnh nhất là sự kiên nhẫn',
  'tip: Hack có đạo đức là hack vì tri thức, không vì phá hoại',
  'tip: Càng đọc nhiều, càng hiểu rằng mình chưa biết gì cả',
  'tip: Backtick Os Command Rút Gọn', 
];
  let idx = 0;
  setInterval(()=>{
    const row = document.createElement('div');
    row.className = 'out';
    row.textContent = '[*] ' + lines[idx % lines.length];
    term.appendChild(row);
    term.scrollTop = term.scrollHeight;
    idx++;
  }, 2200);
  const f = document.getElementById('file-upload');
  if (f) {
    f.addEventListener('change', () => {
      if (f.files && f.files.length) document.body.classList.add('file-picked');
      else document.body.classList.remove('file-picked');
    });
  }
</script>
</body>
</html>