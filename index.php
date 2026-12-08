<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$status = $_GET['status'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Sai Sai Oo Thar focuses on red teaming and backend development, with a foundation in ethical hacking, Python, SQL, and networking.">
  <meta name="theme-color" content="#101310">
  <title>Sai Sai Oo Thar — Red Teaming &amp; Backend Developer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-theme="dark">
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <nav class="site-nav wrap" aria-label="Main navigation">
      <a href="#home" class="brand" aria-label="Sai Sai Oo Thar home"><span aria-hidden="true">&gt; </span>sai_sai_oo_thar<span class="brand-cursor" aria-hidden="true">_</span></a>
      <button class="menu-toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Open navigation"><span></span><span></span></button>
      <div id="nav-links" class="nav-links">
        <a href="#about">About</a>
        <a href="#skills">Toolkit</a>
        <a href="#work">Projects</a>
        <a href="#journey">Education</a>
        <a href="#contact">Contact</a>
        <button class="theme-toggle" type="button" aria-label="Switch to light theme" title="Switch theme"><span aria-hidden="true">◐</span></button>
      </div>
    </nav>
  </header>

  <main id="main">
    <section id="home" class="hero wrap">
      <div class="hero-copy">
        <p class="command-label"><span class="prompt-mark">$</span> whoami</p>
        <h1>Sai Sai<br><span>Oo Thar</span></h1>
        <p class="hero-role">Red Teaming <span>|</span> Backend Developer</p>
        <p class="hero-location"><span aria-hidden="true">⌖</span> Yangon, Myanmar</p>
        <p class="hero-intro">My focus is authorized red-team practice and backend development. I’m building on a foundation in Python, SQL, Linux, and networking through hands-on labs and computing coursework.</p>
        <div class="hero-actions">
          <a href="#work" class="button button-primary"><span class="prompt-mark">./</span> View projects <span aria-hidden="true">↘</span></a>
          <a href="#contact" class="text-link">Get in touch <span aria-hidden="true">↗</span></a>
        </div>
      </div>
      <aside class="profile-terminal" aria-label="Profile summary in JSON format">
        <div class="terminal-bar"><div class="terminal-dots" aria-hidden="true"><i></i><i></i><i></i></div><span>~/sai-sai/profile.json</span><span class="terminal-lock" aria-hidden="true">⌑</span></div>
        <div class="terminal-body">
          <div class="terminal-line"><span class="line-number">01</span><span class="code-punct">{</span></div>
          <div class="terminal-line"><span class="line-number">02</span><span class="code-indent"><span class="code-key">"current_path"</span><span class="code-punct">:</span> <span class="code-string">"Red Team + Backend"</span><span class="code-punct">,</span></span></div>
          <div class="terminal-line"><span class="line-number">03</span><span class="code-indent"><span class="code-key">"focus"</span><span class="code-punct">:</span> <span class="code-bracket">[</span></span></div>
          <div class="terminal-line"><span class="line-number">04</span><span class="code-indent code-indent-more"><span class="code-string">"authorized security labs"</span><span class="code-punct">,</span></span></div>
          <div class="terminal-line"><span class="line-number">05</span><span class="code-indent code-indent-more"><span class="code-string">"Python + SQL"</span><span class="code-punct">,</span></span></div>
          <div class="terminal-line"><span class="line-number">06</span><span class="code-indent code-indent-more"><span class="code-string">"relational databases"</span></span></div>
          <div class="terminal-line"><span class="line-number">07</span><span class="code-indent"><span class="code-bracket">]</span><span class="code-punct">,</span></span></div>
          <div class="terminal-line"><span class="line-number">08</span><span class="code-indent"><span class="code-key">"location"</span><span class="code-punct">:</span> <span class="code-string">"Yangon, Myanmar"</span><span class="code-punct">,</span></span></div>
          <div class="terminal-line"><span class="line-number">09</span><span class="code-indent"><span class="code-key">"approach"</span><span class="code-punct">:</span> <span class="code-string">"learn, build, test"</span></span></div>
          <div class="terminal-line"><span class="line-number">10</span><span class="code-punct">}</span></div>
          <div class="terminal-footer"><span><i></i> PROFILE LOADED</span><span class="clock-display"><span class="clock-label">YANGON TIME · MMT</span><time id="yangon-clock" datetime="" aria-label="Current date and time in Yangon, Myanmar">SYNCING CLOCK…</time></span></div>
        </div>
      </aside>
    </section>

    <section id="about" class="section wrap">
      <div class="section-heading"><p class="command-label"><span class="prompt-mark">&gt;</span> about</p><span class="section-index">01 / PROFILE</span></div>
      <div class="about-grid">
        <h2>Build it.<br><span>Test it.</span> Secure it.</h2>
        <div class="about-copy">
          <p>I have a Level 4 Diploma in Computing and training in ethical hacking and networking. I’m focusing on two connected areas: authorized red-team practice and backend development.</p>
          <p>My current foundation includes Python, SQL, relational database design, Linux, and networking. I use coursework, CTFs, and security labs to practice assessing systems and to keep developing as a server-side developer.</p>
          <a href="assets/Sai_Sai_Oo_Thar_CV.docx" download class="text-link resume-link"><span class="prompt-mark">↓</span> Download résumé</a>
        </div>
      </div>
    </section>

    <section id="skills" class="section wrap">
      <div class="section-heading"><p class="command-label"><span class="prompt-mark">&gt;</span> skills</p><span class="section-index">02 / TOOLKIT</span></div>
      <div class="skill-groups">
        <article class="skill-group"><div class="skill-group-heading"><span class="skill-symbol">01</span><h3>Red teaming</h3></div><div class="skill-tags"><span>Ethical hacking</span><span>Vulnerability assessment</span><span>CTF practice</span><span>Nmap</span><span>Metasploit</span><span>BeEF</span><span>Netcat</span><span>Kali Linux</span><span>Parrot Security OS</span></div></article>
        <article class="skill-group"><div class="skill-group-heading"><span class="skill-symbol">02</span><h3>Backend foundations</h3></div><div class="skill-tags"><span>Python</span><span>SQL</span><span>Relational databases</span><span>Data integrity</span><span>Algorithms &amp; logic</span><span>Software engineering</span></div></article>
        <article class="skill-group"><div class="skill-group-heading"><span class="skill-symbol">03</span><h3>Networking &amp; systems</h3></div><div class="skill-tags"><span>TCP/IP</span><span>DNS · DHCP</span><span>VLANs · ACLs</span><span>VPN · Firewalls</span><span>Router / switch configuration</span><span>Linux · Ubuntu</span><span>Windows Server basics</span><span>VirtualBox · VMware</span></div></article>
        <article class="skill-group"><div class="skill-group-heading"><span class="skill-symbol">04</span><h3>Security analysis</h3></div><div class="skill-tags"><span>Wireshark</span><span>Email forensics</span><span>Phishing analysis</span><span>SPF · DKIM · DMARC</span><span>VirusTotal</span><span>WHOIS · MX</span><span>JSON / SIEM reporting</span></div></article>
      </div>
      <div class="focus-roadmap"><span class="focus-roadmap-label">NEXT AREAS TO BUILD</span><span>REST API design</span><span>Authentication &amp; access control</span><span>Backend testing</span></div>
    </section>

    <section id="work" class="section work-section">
      <div class="wrap">
      <div class="section-heading"><p class="command-label"><span class="prompt-mark">&gt;</span> selected_work</p><span class="section-index">03 / PROJECTS &amp; LABS</span></div>
        <p class="section-intro">Red-team practice, backend and database coursework, and security tools built while learning.</p>
        <div class="project-grid">
          <article class="project-card project-featured">
            <div class="project-art redteam-art" aria-hidden="true"><span class="art-label">SECURITY LAB / 05</span><div class="redteam-mark"><span>RED</span><b>TEAM</b><i>LAB_</i></div><div class="redteam-orbit"></div></div>
            <div class="project-content"><div class="project-meta"><span>RED TEAMING</span><span>LAB 01</span></div><h3>Redteaming</h3><p>Authorized red-team practice and security lab work. The repository has the project code and further details.</p><div class="project-bottom"><div class="project-tags"><span>Red teaming</span><span>Security labs</span></div><a class="project-link" href="https://github.com/strangered53/Redteaming" target="_blank" rel="noopener noreferrer">GitHub <span aria-hidden="true">↗</span></a></div></div>
          </article>
          <article class="project-card">
            <div class="project-art database-art" aria-hidden="true"><span class="art-label">DATA MODEL / 03</span><div class="schema-row"><span>records</span><b>──</b><span>access rules</span></div><div class="schema-row"><span>users</span><b>──</b><span>audit log</span></div><div class="schema-note">SQL / INTEGRITY / ACCESS</div></div>
            <div class="project-content"><div class="project-meta"><span>BACKEND / DATA</span><span>PROJECT 03</span></div><h3>Relational Database Project</h3><p>Designed a relational SQL database with attention to data integrity and access security.</p><div class="project-tags"><span>SQL</span><span>Relational design</span><span>Data integrity</span></div></div>
          </article>
          <article class="project-card">
            <div class="project-art terminal-art" aria-hidden="true"><span class="art-label">PRACTICE / 02</span><div class="terminal-command"><span>┌─[ lab ]</span><span>└─$ nmap <i>-sV</i> target</span><span class="terminal-result">review → verify → document<span class="cursor-block">_</span></span></div></div>
            <div class="project-content"><div class="project-meta"><span>SECURITY PRACTICE</span><span>LAB 02</span></div><h3>Vulnerability &amp; CTF Exercises</h3><p>Practiced identifying and remediating weaknesses in simulated ethical hacking exercises.</p><div class="project-tags"><span>Nmap</span><span>Metasploit</span><span>CTF</span></div></div>
          </article>
          <article class="project-card">
            <div class="project-art network-art" aria-hidden="true"><span class="art-label">NETWORK MAP / 01</span><div class="network-map"><i></i><i></i><i></i><i></i><i></i><b></b><span></span></div><div class="network-caption"><span>VLAN 10</span><span>ACL</span><span>VLAN 20</span></div></div>
            <div class="project-content"><div class="project-meta"><span>NETWORK SECURITY</span><span>LAB 01</span></div><h3>Segmented Network Lab</h3><p>Designed a segmented LAN with VLANs and ACLs to practice network isolation and access control.</p><div class="project-tags"><span>VLANs</span><span>ACLs</span><span>Networking</span></div></div>
          </article>
          <article class="project-card">
            <div class="project-art email-art" aria-hidden="true"><span class="art-label">MESSAGE TRIAGE / 04</span><div class="email-flow"><span>HEADERS</span><b>→</b><span>INDICATORS</span><b>→</b><span>REPORT</span></div><div class="email-code">spf: check&nbsp;&nbsp; dkim: verify&nbsp;&nbsp; dmarc: review</div></div>
            <div class="project-content"><div class="project-meta"><span>EMAIL SECURITY</span><span>PYTHON TOOL</span></div><h3>Email SOC Toolkit</h3><p>Python tool for email header analysis, phishing indicators, attachment and URL triage, and sender OSINT.</p><div class="project-bottom"><div class="project-tags"><span>Python</span><span>SPF / DKIM / DMARC</span><span>OSINT</span></div><a class="project-link" href="https://github.com/strangered53/Emailtracker" target="_blank" rel="noopener noreferrer">GitHub <span aria-hidden="true">↗</span></a></div></div>
          </article>
        </div>
      </div>
    </section>

    <section id="journey" class="section wrap">
      <div class="section-heading"><p class="command-label"><span class="prompt-mark">&gt;</span> education_and_training</p><span class="section-index">04 / JOURNEY</span></div>
      <p class="section-intro">Formal study and professional development shaping my security foundations.</p>
      <div class="timeline">
        <article class="timeline-row"><span class="timeline-date">APR 2026</span><div class="timeline-entry"><h3>Diploma in Networking &amp; CCNA</h3><p>NiT Institute · Networking and CCNA professional development.</p></div><span class="timeline-type">Training</span></article>
        <article class="timeline-row"><span class="timeline-date">JAN 2026</span><div class="timeline-entry"><h3>CompTIA Security+ (SY0-701) Camp</h3><p>Techno Learn Technology Training Center.</p></div><span class="timeline-type">Training</span></article>
        <article class="timeline-row"><span class="timeline-date">DEC 2025</span><div class="timeline-entry"><h3>Ethical Hacking and Cyber Security</h3><p>Techno Learn Technology Training Center.</p></div><span class="timeline-type">Training</span></article>
        <article class="timeline-row"><span class="timeline-date">LEVEL 4</span><div class="timeline-entry"><h3>NCC Diploma in Computing</h3><p>Techno Learn Technology Training School · Networks, systems, databases, algorithms, front-end development, and software engineering.</p></div><span class="timeline-type">Education</span></article>
      </div>
    </section>

    <section id="contact" class="section contact-section">
      <div class="wrap contact-grid">
        <div class="contact-copy"><div class="section-heading"><p class="command-label"><span class="prompt-mark">&gt;</span> contact</p><span class="section-index">05 / SAY HELLO</span></div><h2>Let’s make<br><span>systems safer.</span></h2><p>For questions about my projects, security labs, or potential collaborations, send me a message.</p><a class="email-link" href="mailto:philipsrex7@gmail.com">philipsrex7@gmail.com <span aria-hidden="true">↗</span></a><div class="social-links"><a href="https://tryhackme.com/p/kieranjr" target="_blank" rel="noopener noreferrer">TryHackMe <span aria-hidden="true">↗</span></a><a href="https://github.com/kieranjr" target="_blank" rel="noopener noreferrer">GitHub <span aria-hidden="true">↗</span></a></div></div>
        <div class="contact-form-wrap">
          <?php if ($status === 'sent'): ?><p class="form-alert success" role="status">Thanks — your message is on its way.</p><?php elseif ($status === 'error'): ?><p class="form-alert error" role="alert">Something went wrong. Please check your details and try again.</p><?php endif; ?>
          <form action="submit.php" method="post" class="contact-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="honeypot" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
            <label for="name">Your name</label><input id="name" name="name" autocomplete="name" maxlength="100" required placeholder="Jane Smith">
            <label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" maxlength="254" required placeholder="jane@example.com">
            <label for="message">A little about your project</label><textarea id="message" name="message" rows="4" maxlength="5000" required placeholder="What would you like to discuss?"></textarea>
            <button class="button button-primary" type="submit"><span class="prompt-mark">$</span> Send message <span aria-hidden="true">↗</span></button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer"><div class="wrap footer-inner"><a href="#home" class="brand"><span aria-hidden="true">&gt; </span>sai_sai_oo_thar<span class="brand-cursor" aria-hidden="true">_</span></a><p>Yangon, Myanmar · © <span id="year">2026</span> Sai Sai Oo Thar</p><div><a href="mailto:philipsrex7@gmail.com">Email ↗</a><a href="assets/Sai_Sai_Oo_Thar_CV.docx" download>Résumé ↓</a></div></div></footer>
  <script src="assets/js/main.js" defer></script>
</body>
</html>
