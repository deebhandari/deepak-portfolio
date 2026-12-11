<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/db.php';
$projects = get_projects();
$posts = get_posts();

$social = [
  'GitHub'    => ['https://github.com/deebhandari', '<path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>'],
  'Facebook'  => ['https://facebook.com/dipaka.mandavya', '<path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/>'],
  'TikTok'    => ['https://tiktok.com/@deepakbhandari228', '<path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>'],
  // Replace the Instagram link below with your own profile URL.
  'Instagram' => ['https://www.instagram.com/', '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.3" cy="6.7" r="1.2"/>'],
  'WhatsApp'  => ['https://wa.me/9779821608978?text=Namaste%20Deepak%2C%20I%20found%20your%20portfolio%20and%20wanted%20to%20connect.', '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>'],
];
function social_row(array $social, string $cls = 'soc'): void {
    echo '<div class="' . $cls . '">';
    foreach ($social as $name => [$url, $svg]) {
        echo '<a href="' . e($url) . '" target="_blank" rel="noopener" aria-label="' . e($name) . '" title="' . e($name) . '"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">' . $svg . '</svg></a>';
    }
    echo '</div>';
}
$skills = [
  'Frontend' => ['HTML5','CSS3','JavaScript','Bootstrap','Responsive design'],
  'Backend' => ['PHP','Python','REST API','Backend logic'],
  'Databases' => ['MySQL','MongoDB'],
  'Languages' => ['Python','Java','JavaScript','C','C#'],
  'Tools' => ['Git','GitHub','VS Code','AI dev tools'],
  'Creative' => ['Photoshop','Canva','CapCut','UI/UX'],
];
$experience = [
  ['Full Stack Developer (Fresher)','Academic and personal projects','Present',['Built database-driven web applications covering frontend design, PHP backend logic and MySQL integration.','Delivered three full stack projects: ShopEMart, Organ Donation System and Disaster Management System.','Work with Git and GitHub, debug code and learn new technologies quickly.']],
  ['Frontend Development Training','Skill Shikshya','Certificate',['Trained in HTML, CSS, JavaScript and React.','Built responsive, component-based user interfaces.']],
  ['AI and Machine Learning Training','Shahid Smarak College','10 days',['Covered the fundamentals of artificial intelligence and machine learning.']],
];
$services = [
  ['Website development','Responsive, clean and maintainable websites built around your needs.'],
  ['Full stack applications','PHP and MySQL applications with login, dashboards, carts and payments.'],
  ['Database design','MySQL schemas that keep data organised, secure and easy to query.'],
  ['UI/UX and graphic design','Interfaces and graphics designed with Photoshop and Canva.'],
  ['Training and mentoring','Helping students with coding and computer problems.'],
];
$achievements = [
  ['Frontend Development certificate','Completed training in HTML, CSS, JavaScript and React at Skill Shikshya.'],
  ['AI and ML training','Finished a 10-day training on AI and machine learning fundamentals at Shahid Smarak College.'],
  ['Graphic Design training','Completed a 15-day hands-on graphic design program.'],
  ['Canva Bootcamp','Completed a one-week Canva bootcamp at Shahid Smarak College.'],
  ['E-commerce with eSewa','Built ShopEMart with eSewa payment integration and Cash on Delivery.'],
  ['Three full stack projects','Shipped shopping, organ donation and disaster management systems.'],
];
$tiles = ['HTML','CSS','JS','PHP','SQL','Git','AI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Deepak Bhandari | Full Stack Developer, Kathmandu</title>
<meta name="description" content="Portfolio of Deepak Bhandari, a BCA student and full stack developer building PHP and MySQL web applications in Kathmandu, Nepal.">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<script>try{var t=localStorage.getItem('theme');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Sora:wght@500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="nav">
  <a class="brand" href="#home"><b>DB</b>Deepak Bhandari</a>
  <nav id="links" aria-label="Main">
    <a href="#home" class="active">Home</a><a href="#about">About</a><a href="#experience">Experience</a><a href="#education">Education</a><a href="#skills">Skills</a><a href="#projects">Projects</a><a href="#services">Services</a><a href="#achievements">Achievements</a><a href="#blog">Blog</a><a href="#contact">Contact</a>
  </nav>
  <div class="tools">
    <button id="theme" class="ic" aria-label="Switch light or dark theme">◐</button>
    <button id="menu" class="ic" aria-label="Open menu" aria-expanded="false">☰</button>
  </div>
</header>

<main>
<section id="home" class="hero">
  <div class="hero-copy">
    <p class="badge">Hello, I’m Deepak Bhandari</p>
    <h1>Full Stack Developer <span class="grad">&amp; BCA Student</span></h1>
    <p class="lead">I build database-driven websites with PHP and MySQL, from the interface to the backend, and I’m learning AI along the way.</p>
    <div class="btns">
      <a class="btn primary" href="#projects">Explore my work</a>
      <a class="btn" href="assets/Deepak_Bhandari_CV.pdf" download>Download resume</a>
    </div>
    <p class="typed"><span id="typed"></span></p>
    <?php social_row($social); ?>
  </div>
  <figure class="profile">
    <?php foreach ($tiles as $i => $t): ?><span class="tile t<?= $i + 1 ?>"><?= e($t) ?></span><?php endforeach; ?>
    <div class="frame"><img src="assets/img/profile.jpg" alt="Deepak Bhandari at his desk with a laptop and monitor" width="900" height="823" fetchpriority="high"></div>
    <figcaption class="avail"><i class="dot"></i>Available for IT and web collaboration</figcaption>
  </figure>
</section>

<section id="about" class="sec">
  <h2>About me</h2>
  <div class="about">
    <div class="prose">
      <p>I’m a motivated full stack developer (fresher) and BCA student in Kathmandu with hands-on experience building database-driven web applications through academic projects.</p>
      <p>I care about practical technology and clean, maintainable code. I enjoy teaching too, so I often help fellow students with coding and computer problems.</p>
      <div class="btns"><a class="btn primary" href="assets/Deepak_Bhandari_CV.pdf" download>Download CV</a><a class="btn" href="#contact">Hire me</a></div>
    </div>
    <dl class="facts">
      <div><dt>Role</dt><dd>Full stack developer</dd></div>
      <div><dt>Focus</dt><dd>Web development</dd></div>
      <div><dt>Location</dt><dd>Kathmandu, Nepal</dd></div>
      <div><dt>Interests</dt><dd>AI, web, UI/UX</dd></div>
    </dl>
  </div>
</section>

<section id="experience" class="sec">
  <h2>Experience</h2>
  <ol class="timeline">
    <?php foreach ($experience as $x): ?>
    <li><span class="yr"><?= e($x[2]) ?></span><h3><?= e($x[0]) ?></h3><p class="psub"><?= e($x[1]) ?></p><ul class="bul"><?php foreach ($x[3] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul></li>
    <?php endforeach; ?>
  </ol>
</section>

<section id="education" class="sec">
  <h2>Education</h2>
  <ol class="timeline">
    <li><span class="yr">2023–2027, in progress</span><h3>Bachelor of Computer Application</h3><p>Shahid Smarak College, Kirtipur, Kathmandu</p></li>
    <li><span class="yr">Higher secondary (+2)</span><h3>Novel Secondary School</h3><p>Bardagoriya, Kailali. GPA 2.93</p></li>
    <li><span class="yr">School Leaving Certificate</span><h3>Sarvodhaya Vidhaya Mandir</h3><p>Lamki Chuha-08, Kailali. GPA 2.80</p></li>
  </ol>
</section>

<section id="skills" class="sec">
  <h2>Skills</h2>
  <div class="grid">
    <?php foreach ($skills as $group => $items): ?>
      <div class="card"><h3><?= e($group) ?></h3><ul class="chips"><?php foreach ($items as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul></div>
    <?php endforeach; ?>
  </div>
</section>

<section id="projects" class="sec">
  <h2>Projects</h2>
  <p class="sub">Each one uses a PHP backend and a MySQL database.</p>
  <div class="projects">
    <?php foreach ($projects as $p): ?>
    <article class="pcard tilt">
      <div class="shot"><img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?> home page screenshot" loading="lazy"></div>
      <div class="pbody">
        <h3><?= e($p['title']) ?></h3>
        <p class="psub"><?= e($p['subtitle']) ?></p>
        <p><?= e($p['description']) ?></p>
        <ul class="chips"><?php foreach (explode(',', $p['tech']) as $t): ?><li><?= e(trim($t)) ?></li><?php endforeach; ?></ul>
        <div class="plinks">
          <?php if (!empty($p['github_url'])): ?><a href="<?= e($p['github_url']) ?>" target="_blank" rel="noopener">View on GitHub</a><?php endif; ?>
          <?php if (!empty($p['live_url'])): ?><a href="<?= e($p['live_url']) ?>" target="_blank" rel="noopener">Open live site</a><?php endif; ?>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="services" class="sec">
  <h2>Services</h2>
  <div class="grid">
    <?php foreach ($services as $s): ?><div class="card"><h3><?= e($s[0]) ?></h3><p><?= e($s[1]) ?></p></div><?php endforeach; ?>
  </div>
</section>

<section id="achievements" class="sec">
  <h2>Achievements</h2>
  <div class="grid">
    <?php foreach ($achievements as $a): ?><div class="card ach"><h3><?= e($a[0]) ?></h3><p><?= e($a[1]) ?></p></div><?php endforeach; ?>
  </div>
</section>

<section id="blog" class="sec">
  <h2>Blog</h2>
  <p class="sub">Notes on web development, security and AI.</p>
  <div class="grid">
    <?php foreach ($posts as $b): ?>
    <article class="card post"><p class="meta"><span class="tag"><?= e($b['category']) ?></span><?= e(date('M j, Y', strtotime($b['created_at']))) ?></p><h3><?= e($b['title']) ?></h3><p><?= e($b['excerpt']) ?></p></article>
    <?php endforeach; ?>
  </div>
</section>

<section id="contact" class="sec">
  <h2>Contact</h2>
  <div class="contact">
    <div class="prose">
      <p>Have a project, an opening or a question? Send a message and I’ll reply by email.</p>
      <p><a href="mailto:deebhandari049@gmail.com">deebhandari049@gmail.com</a><br><a href="tel:+9779821608978">+977-9821608978</a><br>Kathmandu, Nepal</p>
      <?php social_row($social); ?>
    </div>
    <form id="contactForm" class="card" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <label>Your name<input name="name" required minlength="2" maxlength="100" autocomplete="name"></label>
      <label>Email address<input name="email" type="email" required maxlength="254" autocomplete="email"></label>
      <label>Message<textarea name="message" rows="5" required minlength="10" maxlength="3000"></textarea></label>
      <button class="btn primary" type="submit">Send message</button>
      <p id="formMsg" role="status"></p>
    </form>
  </div>
</section>
</main>

<footer>
  <?php social_row($social); ?>
  <p>© <?= date('Y') ?> Deepak Bhandari. Built with HTML, CSS, JavaScript, PHP and MySQL.</p>
</footer>

<a id="wa" class="fab" href="<?= e($social['WhatsApp'][0]) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor" aria-hidden="true"><?= $social['WhatsApp'][1] ?></svg></a>
<button id="chatBtn" class="fab" aria-label="Ask the AI assistant" aria-expanded="false">AI</button>
<div id="chat" aria-hidden="true">
  <div class="chead"><strong>Ask about Deepak</strong><button id="chatX" aria-label="Close chat">Close</button></div>
  <div id="cmsgs" aria-live="polite"><div class="m b">Hi, I can answer questions about Deepak’s skills, projects, education and contact details.</div></div>
  <div class="cchips"><button>Skills</button><button>Tell me about ShopEMart</button><button>How can I contact you?</button></div>
  <form id="chatForm"><input id="cin" placeholder="Ask a question" maxlength="500" autocomplete="off" aria-label="Your question"><button class="btn primary" type="submit">Send</button></form>
</div>
<script src="js/main.js"></script>
</body>
</html>
