<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Full Stack Web Architecture",
    "description" => "Semantic HTML5 structure, modern CSS Grid and Flexbox layouts, HTTP workflows, and server deployment.",
    "image" => "media/study-desk.jpg",
    "alt" => "Student using a laptop with reference books on a wooden study desk",
    "link" => "#guides",
    "topics" => [
      "Accessible document landmarks",
      "Responsive breakpoints & fluid spacing",
      "SSH & SCP server publishing"
    ],
    "featured" => true,
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "Relational Schemas & SQL",
    "description" => "Normalization, foreign-key integrity, indexed queries, and transaction safety for web apps.",
    "image" => "media/digital-catalog.jpg",
    "alt" => "Tablet displaying a grid of digital reading resources and study guides",
    "link" => "#guides",
    "category" => ["Level" => "Beginner", "Length" => "8 weeks"]
  ],
  [
    "title" => "Git Workflows & UML Modeling",
    "description" => "Branch management, clean commit history, sequence diagrams, and requirement traceability.",
    "image" => "media/lecture-hall.jpg",
    "alt" => "Students seated in a university lecture hall facing the presentation screen",
    "link" => "#guides",
    "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Koshi Academic Hub | Student Learning Resource Platform</title>
  <style>
    :root {
      --bg-page: #f4f7fb;
      --bg-surface: #ffffff;
      --bg-subtle: #eef3f9;
      --text-primary: #142033;
      --text-secondary: #4a5b73;
      --accent: #164e87;
      --accent-hover: #0f3863;
      --accent-soft: #e3eef9;
      --border-color: #d6e0ec;
      --radius-sm: 8px;
      --radius-md: 12px;
      --shadow-sm: 0 2px 8px rgba(20, 32, 51, 0.06);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      line-height: 1.6;
      color: var(--text-primary);
      background-color: var(--bg-page);
    }

    img {
      display: block;
      max-width: 100%;
      height: auto;
    }

    a {
      color: var(--accent);
      text-decoration: none;
    }

    a:hover {
      color: var(--accent-hover);
      text-decoration: underline;
    }

    .site-header {
      background-color: var(--bg-surface);
      border-bottom: 1px solid var(--border-color);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .brand-bar {
      max-width: 1200px;
      margin: 0 auto;
      padding: 1rem 1.25rem;
      display: flex;
      flex-direction: row;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
    }

    .brand-identity {
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 0.85rem;
    }

    .brand-identity h1 {
      margin: 0;
      font-size: 1.35rem;
      line-height: 1.2;
    }

    .tagline {
      margin: 0.15rem 0 0;
      font-size: 0.875rem;
      color: var(--text-secondary);
    }

    .brand-badge {
      background-color: var(--accent);
      color: #ffffff;
      font-weight: 700;
      font-size: 0.85rem;
      padding: 0.45rem 0.7rem;
      border-radius: var(--radius-sm);
      letter-spacing: 0.04em;
    }

    .nav-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: row;
      flex-wrap: wrap;
      justify-content: flex-end;
      align-items: center;
      gap: 0.5rem;
    }

    .nav-list a {
      display: inline-block;
      padding: 0.45rem 0.8rem;
      border-radius: var(--radius-sm);
      font-weight: 600;
      font-size: 0.95rem;
      transition: background-color 0.2s ease, color 0.2s ease;
    }

    .nav-list a:hover {
      background-color: var(--accent-soft);
      text-decoration: none;
    }

    .page-shell {
      max-width: 1200px;
      margin: 1.75rem auto;
      padding: 0 1.25rem;
      display: grid;
      grid-template-columns: minmax(0, 2.4fr) minmax(260px, 1fr);
      gap: 1.75rem;
      align-items: start;
    }

    .main-content {
      display: flex;
      flex-direction: column;
      gap: 1.75rem;
    }

    .content-section,
    .sidebar-card {
      background-color: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      padding: 1.5rem;
      box-shadow: var(--shadow-sm);
    }

    .section-header h2 {
      margin: 0 0 0.35rem;
      font-size: 1.3rem;
    }

    .section-header p {
      margin: 0 0 1.25rem;
      color: var(--text-secondary);
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 1rem;
    }

    .resource-card {
      background-color: var(--bg-subtle);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      padding: 1.15rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 0.75rem;
      transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .resource-card:hover {
      transform: translateY(-3px);
      border-color: var(--accent);
      box-shadow: var(--shadow-sm);
    }

    .featured-card {
      grid-column: span 2;
      background-color: var(--accent-soft);
      border-color: #b7d0ea;
    }

    .resource-card h3 {
      margin: 0;
      font-size: 1.08rem;
    }

    .resource-card p {
      margin: 0;
      font-size: 0.94rem;
      color: var(--text-secondary);
    }

    .card-tag {
      align-self: flex-start;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--accent);
      background-color: var(--bg-surface);
      padding: 0.2rem 0.55rem;
      border-radius: 999px;
      border: 1px solid var(--border-color);
    }

    .topic-list {
      margin: 0;
      padding-left: 1.2rem;
      font-size: 0.92rem;
    }

    .card-link {
      font-weight: 600;
      font-size: 0.92rem;
    }

    .media-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1rem;
    }

    .media-figure {
      margin: 0;
      background-color: var(--bg-subtle);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-sm);
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .media-figure img {
      width: 100%;
      aspect-ratio: 16 / 10;
      object-fit: cover;
    }

    .media-figure figcaption {
      padding: 0.65rem 0.75rem;
      font-size: 0.85rem;
      color: var(--text-secondary);
    }

    .av-stack {
      margin-top: 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .av-box {
      background-color: var(--bg-subtle);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-sm);
      padding: 1rem;
    }

    .av-box h3 {
      margin: 0 0 0.25rem;
      font-size: 1rem;
    }

    .av-box p {
      margin: 0 0 0.75rem;
      font-size: 0.9rem;
      color: var(--text-secondary);
    }

    .media-player {
      width: 100%;
      max-height: 320px;
      border-radius: var(--radius-sm);
    }

    .checklist {
      margin: 0;
      padding-left: 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }

    .summary-box {
      margin-top: 1.25rem;
      padding-top: 1rem;
      border-top: 1px solid var(--border-color);
    }

    .summary-box h3 {
      margin: 0 0 0.5rem;
      font-size: 1.05rem;
    }

    .summary-list {
      margin: 0 0 0.75rem;
      padding-left: 1.25rem;
    }

    .total-time {
      margin: 0;
      font-weight: 700;
      color: var(--accent);
    }

    .sidebar {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    .sidebar-card h2 {
      margin: 0 0 0.85rem;
      font-size: 1.1rem;
    }

    .notice-list,
    .link-list,
    .footer-links {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
      font-size: 0.92rem;
    }

    .notice-list li {
      padding-bottom: 0.65rem;
      border-bottom: 1px solid var(--border-color);
    }

    .notice-list li:last-child {
      padding-bottom: 0;
      border-bottom: none;
    }

    .site-footer {
      background-color: var(--text-primary);
      color: #e6edf7;
      margin-top: 2.5rem;
      padding: 2rem 1.25rem;
    }

    .footer-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1.5rem;
    }

    .footer-grid h2,
    .footer-grid h3 {
      margin: 0 0 0.5rem;
      font-size: 1rem;
      color: #ffffff;
    }

    .footer-grid p {
      margin: 0;
      font-size: 0.9rem;
      color: #c2d0e2;
    }

    .site-footer a {
      color: #9ec5f8;
    }

    .site-footer a:hover {
      color: #ffffff;
    }

    @media (max-width: 900px) {
      .page-shell {
        grid-template-columns: 1fr;
      }

      .media-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 600px) {
      .site-header {
        position: static;
      }

      .brand-bar {
        flex-direction: column;
        align-items: flex-start;
      }

      .nav-list {
        width: 100%;
        justify-content: flex-start;
      }

      .card-grid,
      .media-grid,
      .footer-grid {
        grid-template-columns: 1fr;
      }

      .featured-card {
        grid-column: span 1;
      }

      .content-section,
      .sidebar-card {
        padding: 1.1rem;
      }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="brand-bar">
      <div class="brand-identity">
        <span class="brand-badge">5CS045</span>
        <div>
          <h1>Koshi Academic Hub</h1>
          <p class="tagline">Open Course Notes, Lab Guides &amp; Multimedia Study Packs</p>
        </div>
      </div>

      <nav class="main-nav" aria-label="Primary Navigation">
        <ul class="nav-list">
          <li><a href="#modules">Modules</a></li>
          <li><a href="#beginner">Beginner</a></li>
          <li><a href="#multimedia">Multimedia</a></li>
          <li><a href="#guides">Study Guides</a></li>
          <li><a href="#announcements">Notices</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="page-shell">
    <main class="main-content">
      <section id="modules" class="content-section" aria-labelledby="modules-heading">
        <div class="section-header">
          <h2 id="modules-heading">Core Modules &amp; Learning Tracks</h2>
          <p>Curated technical references for full-stack development, data systems, and software engineering.</p>
        </div>

        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="resource-card<?= !empty($course["featured"]) ? " featured-card" : "" ?>">
              <span class="card-tag"><?= $course["category"]["Level"] ?> &bull; <?= $course["category"]["Length"] ?></span>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <?php if (!empty($course["topics"])): ?>
                <ul class="topic-list">
                  <?php foreach ($course["topics"] as $topic): ?>
                    <li><?= $topic ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <a class="card-link" href="<?= $course["link"] ?>">Open Module Notes &rarr;</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner" class="content-section" aria-labelledby="beginner-heading">
        <div class="section-header">
          <h2 id="beginner-heading">Beginner Courses</h2>
          <p>Filtered courses where the level is Beginner.</p>
        </div>

        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="resource-card">
              <span class="card-tag"><?= $course["category"]["Level"] ?> &bull; <?= $course["category"]["Length"] ?></span>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a class="card-link" href="<?= $course["link"] ?>">Open Module Notes &rarr;</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="multimedia" class="content-section" aria-labelledby="multimedia-heading">
        <div class="section-header">
          <h2 id="multimedia-heading">Visuals, Walkthroughs &amp; Audio Briefings</h2>
          <p>Review lab visuals, recorded walkthroughs, and revision audio alongside written notes.</p>
        </div>

        <div class="media-grid">
          <figure class="media-figure">
            <img
              src="media/study-desk.jpg"
              alt="Student using a laptop with reference books on a wooden study desk"
            />
            <figcaption>Figure 1: Focused study desk combining reference books and digital lab notes.</figcaption>
          </figure>

          <figure class="media-figure">
            <img
              src="media/digital-catalog.jpg"
              alt="Tablet displaying a grid of digital reading resources and study guides"
            />
            <figcaption>Figure 2: Browsing structured reading materials on a tablet screen.</figcaption>
          </figure>

          <figure class="media-figure">
            <img
              src="media/lecture-hall.jpg"
              alt="Students seated in a university lecture hall facing the presentation screen"
            />
            <figcaption>Figure 3: Lecture hall session covering core concepts and group discussions.</figcaption>
          </figure>
        </div>

        <div class="av-stack">
          <article class="av-box">
            <h3>Workshop Setup Walkthrough (Video)</h3>
            <p>Watch the folder setup, local browser check, and deployment command sequence.</p>
            <video class="media-player" controls preload="metadata" poster="media/lecture-hall.jpg">
              <source src="media/workshop-intro.mp4" type="video/mp4" />
              Your browser does not support the HTML5 video element.
            </video>
          </article>

          <article class="av-box">
            <h3>Revision Summary Briefing (Audio)</h3>
            <p>Listen to a concise audio recap of layout rules and responsive testing checkpoints.</p>
            <audio class="media-player" controls preload="metadata">
              <source src="media/podcast-notes.mp3" type="audio/mpeg" />
              Your browser does not support the HTML5 audio element.
            </audio>
          </article>
        </div>
      </section>

      <section id="guides" class="content-section" aria-labelledby="guides-heading">
        <div class="section-header">
          <h2 id="guides-heading">Quick Study Checklists</h2>
          <p>Practical habits to keep weekly coursework organized and ready for submission.</p>
        </div>

        <ol class="checklist">
          <li><strong>Validate HTML landmarks:</strong> Confirm each page uses clear structural sections and descriptive alt text.</li>
          <li><strong>Test viewport widths:</strong> Check mobile (375px), tablet (768px), and desktop (1280px+) views.</li>
          <li><strong>Verify media playback:</strong> Ensure images, video, and audio resolve with relative paths.</li>
        </ol>

        <div class="summary-box">
          <h3>Course at a Glance</h3>
          <ul class="summary-list">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= $summary ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
        </div>
      </section>
    </main>

    <aside class="sidebar" aria-label="Announcements and Quick Links">
      <section id="announcements" class="sidebar-card">
        <h2>Academic Notices</h2>
        <ul class="notice-list">
          <li>
            <strong>Week 2 Lab Window:</strong> Keep helper functions in <code>functions.php</code> and test with <code>require_once</code>.
          </li>
          <li>
            <strong>File Naming:</strong> Keep <code>index.php</code> and <code>functions.php</code> at the root of your <code>week2</code> directory.
          </li>
          <li>
            <strong>Peer Review:</strong> Compare mobile stacking and grid alignment during lab hours.
          </li>
        </ul>
      </section>

      <section class="sidebar-card">
        <h2>Reference Links</h2>
        <ul class="link-list">
          <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank" rel="noopener noreferrer">MDN HTML Reference</a></li>
          <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout" target="_blank" rel="noopener noreferrer">MDN CSS Grid Guide</a></li>
          <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout" target="_blank" rel="noopener noreferrer">MDN Flexbox Guide</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <footer class="site-footer">
    <div class="footer-grid">
      <div>
        <h2>Koshi Academic Hub</h2>
        <p>Student Learning Resource Platform for 5CS045 Full Stack Web Development.</p>
      </div>

      <div>
        <h3>Quick Sections</h3>
        <ul class="footer-links">
          <li><a href="#modules">Modules</a></li>
          <li><a href="#beginner">Beginner</a></li>
          <li><a href="#multimedia">Multimedia</a></li>
          <li><a href="#guides">Study Guides</a></li>
        </ul>
      </div>

      <div>
        <h3>Workshop Info</h3>
        <p>Biratnagar International College &bull; HTML, CSS &amp; PHP</p>
      </div>
    </div>
  </footer>
</body>
</html>