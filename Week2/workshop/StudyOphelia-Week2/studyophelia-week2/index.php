<?php
require_once 'functions.php';
require_once 'functions.php'; // second call is ignored: require_once loads the file only once

// Every course uses the same keys. "category" is itself an array
// holding the Length and Level of the course.
$featuredCourses = [
    [
        "code" => "5CS045",
        "title" => "Full Stack Development",
        "description" => "Build and deploy complete web applications: HTML and CSS on the front end, PHP and databases on the back end, all running on your own server.",
        "image" => "images/course-web.svg",
        "alt" => "Illustration of a browser window showing a page laid out with a header, a sidebar and a row of three cards, framed by large angle brackets.",
        "category" => ["Length" => "12 weeks", "Level" => "Beginner"],
        "modules" => ["Semantic HTML and CSS", "PHP and arrays", "Reusable functions", "Databases", "Deploying your site"],
        "link" => ["href" => "#tutorials", "text" => "Start with the layout tutorial"],
        "featured" => true,
    ],
    [
        "code" => "5CS019",
        "title" => "Object-Oriented Design and Programming",
        "description" => "Design software around classes and objects, and use inheritance, polymorphism and interfaces to keep larger programs clean and reusable.",
        "image" => "images/course-oop.svg",
        "alt" => "Illustration of a class diagram: one parent class box at the top connected by lines to two child class boxes below it.",
        "category" => ["Length" => "12 weeks", "Level" => "Intermediate"],
    ],
    [
        "code" => "5CS037",
        "title" => "Concepts and Technologies of AI",
        "description" => "The core ideas behind artificial intelligence, from search and machine learning to neural networks, and the tools used to build them.",
        "image" => "images/course-data.svg",
        "alt" => "Illustration of a scatter plot of data points with a rising line of best fit drawn through them.",
        "category" => ["Length" => "12 weeks", "Level" => "Intermediate"],
    ],
];

// Built-in array functions, wrapped in our own functions (see functions.php)
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>StudyOphelia | Student Learning Resource Platform</title>
  <meta name="description" content="StudyOphelia is a student learning resource platform with tutor-led courses, lecture notes, past papers, tutorials, study films and a focus room for deep work.">
  <meta name="author" content="StudyOphelia">
  <meta name="theme-color" content="#0F3B32">
  <link rel="icon" href="images/crest.svg" type="image/svg+xml">
  <link rel="preload" href="fonts/newsreader-roman.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="fonts/hanken-roman.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to main content</a>

  <!-- ============ HEADER: branding + navigation ============ -->
  <header class="masthead">
    <div class="masthead__bar">
      <a class="brand" href="#top" aria-label="StudyOphelia, back to top">
        <svg class="brand__crest" viewBox="0 0 40 48" aria-hidden="true" focusable="false">
          <path d="M2 46 V20 A18 18 0 0 1 38 20 V46 Z" fill="#0F3B32"/>
          <path d="M6 46 V21 A14 14 0 0 1 34 21 V46" fill="none" stroke="#B8893B" stroke-width="1.2"/>
          <path d="M26.5 18C25 14.2 14.2 13.6 14.2 20.2C14.2 26.4 26.6 25.4 26.6 32.2C26.6 38.6 15.6 38.6 13.4 34.2" fill="none" stroke="#E2C27A" stroke-width="3.2" stroke-linecap="round"/>
        </svg>
        <span class="brand__name">StudyOphelia</span>
        <span class="brand__tag">Student learning resources</span>
      </a>
      <div class="masthead__actions">
        <a class="button button--green" href="#help">Help desk</a>
      </div>
    </div>

    <nav class="tabs" aria-label="Main">
      <ul class="tabs__list">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#pathway">Study cycle</a></li>
        <li><a href="#shelf">Open shelf</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#notices">Notices</a></li>
        <li><a href="#help">Help</a></li>
      </ul>
    </nav>
  </header>

  <main id="main">

    <!-- ============ HERO ============ -->
    <section class="hero" id="top" aria-labelledby="hero-title">
      <div class="hero__blotter">
        <div class="hero__copy">
          <p class="hero__status"><span class="lamp-dot" aria-hidden="true"></span>Reading room open tonight until midnight</p>
          <h1 id="hero-title">The study resources you would build for yourself, if you had the time.</h1>
          <p class="hero__lede">StudyOphelia brings courses, lecture notes, past papers and weekly tutorials together in one quiet place to work. A tutor checks every resource before it goes on the shelf.</p>
          <div class="hero__actions">
            <a class="button button--brass" href="#courses">Browse the catalogue</a>
            <a class="button button--ghost" href="#pathway">Watch the study cycle</a>
          </div>
          <ul class="hero__facts">
            <li>Notes checked by subject tutors</li>
            <li>Past papers with worked solutions</li>
            <li>Live clinics every Tuesday</li>
          </ul>
        </div>
        <figure class="hero__figure">
          <img src="images/reading-room.svg" width="560" height="520"
               alt="Illustration of a reading room at night. A green banker's lamp lights an open notebook on a desk, next to a stack of books and a cup of tea, beneath an arched window full of stars and lined with bookshelves.">
          <figcaption>The StudyOphelia reading room, where every resource is checked by a tutor.</figcaption>
        </figure>
      </div>
    </section>

    <!-- ============ MAIN CONTENT + SIDEBAR ============ -->
    <div class="layout">
      <div class="layout__content">

        <!-- Courses -->
        <section class="section" id="courses" aria-labelledby="courses-title">
          <header class="section__head">
            <h2 id="courses-title">Course catalogue</h2>
            <p><?= count($featuredCourses) ?> courses run this term. Each one has weekly modules, notes you can download and a tutor who replies within a day.</p>
          </header>

          <div class="catalogue">
            <?php foreach ($featuredCourses as $course): ?>
              <?php $isFeatured = !empty($course["featured"]); ?>
              <?php include 'partials/course-card.php'; ?>
            <?php endforeach; ?>
          </div>

          <!-- Beginner courses: array_filter via getCoursesByLevel() -->
          <div class="subsection" id="beginner" aria-labelledby="beginner-title">
            <h3 class="subsection__title" id="beginner-title">Beginner Courses</h3>
            <p class="subsection__intro">New to the subject? These courses assume no prior knowledge.</p>
            <div class="catalogue catalogue--pair">
              <?php foreach ($beginnerCourses as $course): ?>
                <?php $isFeatured = false; ?>
                <?php include 'partials/course-card.php'; ?>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Course at a glance: array_map via getCourseSummaries(); total: array_reduce via getTotalWeeks() -->
          <div class="subsection glance" aria-labelledby="glance-title">
            <h3 class="subsection__title" id="glance-title">Course at a glance</h3>
            <ul class="glance__list">
              <?php foreach ($courseSummaries as $summary): ?>
              <li><?= e($summary) ?></li>
              <?php endforeach; ?>
            </ul>
            <p class="glance__total">Total study time: <strong><?= e($totalWeeks) ?> weeks</strong></p>
          </div>
        </section>

        <!-- Study cycle: video + steps -->
        <section class="section" id="pathway" aria-labelledby="pathway-title">
          <header class="section__head">
            <h2 id="pathway-title">The study cycle</h2>
            <p>Every StudyOphelia course is built around four habits. Watch the 46-second film, then try one habit this week.</p>
          </header>

          <figure class="film">
            <video controls preload="metadata" playsinline width="1280" height="720" poster="images/study-cycle-poster.jpg">
              <source src="media/study-cycle.mp4" type="video/mp4">
              <track kind="captions" src="media/study-cycle.vtt" srclang="en" label="English">
              Your browser cannot play this video. <a href="media/study-cycle.mp4">Download the study cycle film (MP4)</a>.
            </video>
            <figcaption>The study cycle, film 1 of the StudyOphelia study skills series. Turn on captions from the player menu.</figcaption>
          </figure>

          <ol class="cycle">
            <li class="cycle__step">
              <span class="cycle__num" aria-hidden="true">1</span>
              <h3>Plan</h3>
              <p>Each Sunday, put study blocks in your calendar before the week fills up. Treat them like lectures.</p>
            </li>
            <li class="cycle__step">
              <span class="cycle__num" aria-hidden="true">2</span>
              <h3>Learn</h3>
              <p>Work in 25-minute blocks with your phone in another room, then take a five-minute break.</p>
            </li>
            <li class="cycle__step">
              <span class="cycle__num" aria-hidden="true">3</span>
              <h3>Practise</h3>
              <p>Close your notes and test yourself. Flashcards, past papers and explaining aloud all count.</p>
            </li>
            <li class="cycle__step">
              <span class="cycle__num" aria-hidden="true">4</span>
              <h3>Review</h3>
              <p>Come back to each topic after 1, 3, 7, 14 and 30 days. Each review takes less time than the last.</p>
            </li>
          </ol>
        </section>

        <!-- Open shelf: external resources -->
        <section class="section" id="shelf" aria-labelledby="shelf-title">
          <header class="section__head">
            <h2 id="shelf-title">The open shelf</h2>
            <p>Free textbooks and references our tutors use and recommend. Pull a book from the shelf to open it in a new tab.</p>
          </header>

          <ul class="shelf">
            <li class="book book--lamp book--h3 book--w2">
              <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">MDN Web Docs</span><span class="book__by">Mozilla</span>
              </a>
            </li>
            <li class="book book--brass book--h2 book--w1">
              <a href="https://web.dev/learn/css" target="_blank" rel="noopener noreferrer">
                <span class="book__title">Learn CSS</span><span class="book__by">web.dev</span>
              </a>
            </li>
            <li class="book book--glass book--h1 book--w2">
              <a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">Flexbox Guide</span><span class="book__by">CSS-Tricks</span>
              </a>
            </li>
            <li class="book book--paper book--h3 book--w2">
              <a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">CSS Grid Guide</span><span class="book__by">CSS-Tricks</span>
              </a>
            </li>
            <li class="book book--ink book--h2 book--w3">
              <a href="https://openstax.org/subjects" target="_blank" rel="noopener noreferrer">
                <span class="book__title">OpenStax</span><span class="book__by">Rice University</span>
              </a>
            </li>
            <li class="book book--blue book--h1 book--w1">
              <a href="https://owl.purdue.edu/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">Purdue OWL</span><span class="book__by">Purdue</span>
              </a>
            </li>
            <li class="book book--leaf book--h3 book--w3">
              <a href="https://ocw.mit.edu/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">MIT OpenCourseWare</span><span class="book__by">MIT</span>
              </a>
            </li>
            <li class="book book--brass book--h2 book--w2">
              <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">Khan Academy</span><span class="book__by">Nonprofit</span>
              </a>
            </li>
            <li class="book book--lamp book--h1 book--w1">
              <a href="https://www.w3.org/WAI/fundamentals/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">Accessibility</span><span class="book__by">W3C</span>
              </a>
            </li>
            <li class="book book--paper book--h3 book--w2">
              <a href="https://www.gutenberg.org/" target="_blank" rel="noopener noreferrer">
                <span class="book__title">Project Gutenberg</span><span class="book__by">Free ebooks</span>
              </a>
            </li>
          </ul>
        </section>

        <!-- Tutorials -->
        <section class="section" id="tutorials" aria-labelledby="tutorials-title">
          <header class="section__head">
            <h2 id="tutorials-title">Tutorials</h2>
            <p>Short, practical guides written by StudyOphelia tutors. A new one is published every Monday.</p>
          </header>

          <div class="tutorials">
            <article class="tutorial tutorial--lead">
              <figure class="tutorial__figure">
                <img src="images/three-pass-reading.svg" width="640" height="370"
                     alt="Diagram of three copies of a research paper, each more annotated than the last. On the first only the headings are highlighted. On the second key sentences are underlined with notes in the margin. On the third the reader has redrawn the paper's main diagram and ticked it off.">
                <figcaption>The three-pass method gives each reading a different job, so you know when to stop.</figcaption>
              </figure>
              <div class="tutorial__body">
                <p class="tutorial__meta">Research skills, 12 minute read</p>
                <h3>Read a research paper in three passes</h3>
                <p>Reading a paper from the first word to the last is the slowest way to understand it. Read it three times instead, going deeper each time, and stop as soon as you have what you need.</p>
                <ol class="passes">
                  <li><strong>Survey.</strong> Read the title, abstract, headings and conclusion. Decide whether the paper deserves more of your time.</li>
                  <li><strong>Understand.</strong> Read the whole paper but skip the proofs. Note the claims, the evidence and anything you would question.</li>
                  <li><strong>Re-create.</strong> Rebuild the argument from memory as if you were the author. The gaps you find are the parts to study.</li>
                </ol>
                <p class="tutorial__source">Adapted from S. Keshav, <cite>How to Read a Paper</cite> (2007).</p>
              </div>
            </article>

            <article class="tutorial">
              <p class="tutorial__meta">Web, 18 minute read</p>
              <h3>Build a responsive page with Grid and Flexbox</h3>
              <p>Use Grid for the page and Flexbox for the parts inside it, then let media queries rearrange the layout as the screen narrows.</p>
              <details>
                <summary>Show the four steps</summary>
                <ol>
                  <li>Mark up the page with semantic elements first.</li>
                  <li>Lay out the header, main area and sidebar with <code>grid-template-columns</code>.</li>
                  <li>Use Flexbox with <code>gap</code> and <code>flex-wrap</code> for navigation and rows of cards.</li>
                  <li>Add a media query wherever the layout starts to break.</li>
                </ol>
                <a href="https://web.dev/learn/css" target="_blank" rel="noopener noreferrer">Practise with Learn CSS on web.dev</a>
              </details>
            </article>

            <article class="tutorial">
              <p class="tutorial__meta">Study skills, 9 minute read</p>
              <h3>Turn lecture notes into flashcards that work</h3>
              <p>A good card asks one question and has one answer. Here is how to write cards you will actually remember.</p>
              <details>
                <summary>Show the four steps</summary>
                <ol>
                  <li>Rewrite each heading in your notes as a question.</li>
                  <li>Keep every answer to one fact or one idea.</li>
                  <li>Add a diagram or an example to cards about processes.</li>
                  <li>Review new cards the next day, then after 3, 7, 14 and 30 days.</li>
                </ol>
              </details>
            </article>

            <article class="tutorial">
              <p class="tutorial__meta">Writing, 11 minute read</p>
              <h3>Plan an essay backwards from the marking rubric</h3>
              <p>Markers grade against the rubric, so start there and turn each criterion into a paragraph you must write.</p>
              <details>
                <summary>Show the four steps</summary>
                <ol>
                  <li>Copy the top-band description for each criterion.</li>
                  <li>Turn each one into a question your essay must answer.</li>
                  <li>Give each question a paragraph and a piece of evidence.</li>
                  <li>Before you submit, check every paragraph against its criterion.</li>
                </ol>
                <a href="https://owl.purdue.edu/" target="_blank" rel="noopener noreferrer">More essay guides at Purdue OWL</a>
              </details>
            </article>
          </div>
        </section>
      </div>

      <!-- ============ SIDEBAR ============ -->
      <aside class="sidebar" aria-label="Notices and study tools">
        <section class="panel panel--notices" id="notices" aria-labelledby="notices-title">
          <h2 id="notices-title">Notice board</h2>
          <ul class="notices">
            <li>
              <time datetime="2026-12-01"><span>1</span> Dec</time>
              <p><strong>Exam technique clinic tonight</strong> at 7 pm with Dr Amara Osei, in the reading room and online.</p>
            </li>
            <li>
              <time datetime="2026-11-30"><span>30</span> Nov</time>
              <p>Worked solutions for MA 210 past papers from 2021 to 2025 are now on the shelf.</p>
            </li>
            <li>
              <time datetime="2026-11-27"><span>27</span> Nov</time>
              <p>From 7 December the reading room stays open until 2 am for the exam fortnight.</p>
            </li>
            <li>
              <time datetime="2026-11-24"><span>24</span> Nov</time>
              <p>Term 1 results will be released on 16 December at 9 am.</p>
            </li>
          </ul>
        </section>

        <section class="panel panel--due" aria-labelledby="due-title">
          <h2 id="due-title">Due this week</h2>
          <ol class="due">
            <li><span class="due__code">CS 140</span><span class="due__task">Responsive page brief</span><time datetime="2026-12-03T17:00">Thu 5 pm</time></li>
            <li><span class="due__code">WR 101</span><span class="due__task">Essay plan, 300 words</span><time datetime="2026-12-04T23:59">Fri 11:59 pm</time></li>
            <li><span class="due__code">MA 210</span><span class="due__task">Problem set 6</span><time datetime="2026-12-06T21:00">Sun 9 pm</time></li>
          </ol>
        </section>

        <div class="sidebar__follow">
          <section class="panel panel--focus" aria-labelledby="focus-title">
            <h2 id="focus-title">Focus room</h2>
            <p>A calm, wordless loop for deep work. Press play, set a 25-minute timer and put your phone in another room.</p>
            <audio controls loop preload="none">
              <source src="media/focus-room.mp3" type="audio/mpeg">
              Your browser cannot play this audio. <a href="media/focus-room.mp3">Download the Focus Room track (MP3)</a>.
            </audio>
            <p class="panel__small">Ambient piano and rain, 1 min 36 s, repeats until you stop it.</p>
          </section>

          <section class="panel panel--tutor" aria-labelledby="tutor-title">
            <h2 id="tutor-title">Ask a tutor</h2>
            <p>Stuck on a problem? Send it before 9 pm and a tutor will reply by the next morning.</p>
            <a class="button button--green" href="mailto:tutors@studyophelia.example?subject=Question%20for%20a%20tutor">Email the tutor desk</a>
          </section>
        </div>
      </aside>
    </div>

    <!-- ============ HELP ============ -->
    <section class="help" id="help" aria-labelledby="help-title">
      <div class="help__intro">
        <h2 id="help-title">Help desk</h2>
        <p>Answers to the questions students ask most. For anything else, write to us or visit the desk in person.</p>
        <address>
          StudyOphelia reading room<br>
          Level 2, Library Building<br>
          <a href="mailto:hello@studyophelia.example">hello@studyophelia.example</a>
        </address>
        <p class="help__hours">Desk hours: 8 am to 8 pm, Monday to Saturday</p>
      </div>

      <div class="faq">
        <details open>
          <summary>Who can use StudyOphelia?</summary>
          <p>Every student can browse the full course catalogue, the open shelf, every tutorial, the notice board and the Focus Room.</p>
        </details>
        <details>
          <summary>Can I download notes for offline study?</summary>
          <p>Yes. Lecture notes and past papers download as PDFs, and you can save the Focus Room track to listen offline.</p>
        </details>
        <details>
          <summary>How do I ask a tutor a question?</summary>
          <p>Use the Ask a tutor panel to email the tutor desk with your course code and your question. Send it before 9 pm and a tutor will reply by the next morning.</p>
        </details>
        <details>
          <summary>Where do I find the next live clinic?</summary>
          <p>Live clinics run every Tuesday. Extra sessions, such as exam technique clinics, are announced on the notice board.</p>
        </details>
      </div>
    </section>
  </main>

  <!-- ============ FOOTER ============ -->
  <footer class="site-footer">
    <div class="footer__grid">
      <section class="footer__brand" aria-labelledby="footer-brand">
        <svg class="brand__crest" viewBox="0 0 40 48" aria-hidden="true" focusable="false">
          <path d="M2 46 V20 A18 18 0 0 1 38 20 V46 Z" fill="#1C5446"/>
          <path d="M6 46 V21 A14 14 0 0 1 34 21 V46" fill="none" stroke="#B8893B" stroke-width="1.2"/>
          <path d="M26.5 18C25 14.2 14.2 13.6 14.2 20.2C14.2 26.4 26.6 25.4 26.6 32.2C26.6 38.6 15.6 38.6 13.4 34.2" fill="none" stroke="#E2C27A" stroke-width="3.2" stroke-linecap="round"/>
        </svg>
        <h2 id="footer-brand">StudyOphelia</h2>
        <p>A student learning resource platform. Courses, notes, tutorials and a quiet room to work in, all checked by tutors.</p>
      </section>

      <nav class="footer__col" aria-labelledby="footer-explore">
        <h2 id="footer-explore">Explore</h2>
        <ul>
          <li><a href="#courses">Course catalogue</a></li>
          <li><a href="#pathway">The study cycle</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="#notices">Notice board</a></li>
          </ul>
      </nav>

      <section class="footer__col" aria-labelledby="footer-shelf">
        <h2 id="footer-shelf">From the open shelf</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">MDN Web Docs</a></li>
          <li><a href="https://openstax.org/subjects" target="_blank" rel="noopener noreferrer">OpenStax Textbooks</a></li>
          <li><a href="https://owl.purdue.edu/" target="_blank" rel="noopener noreferrer">Purdue OWL</a></li>
          <li><a href="https://ocw.mit.edu/" target="_blank" rel="noopener noreferrer">MIT OpenCourseWare</a></li>
        </ul>
      </section>

      <section class="footer__col" aria-labelledby="footer-visit">
        <h2 id="footer-visit">Visit</h2>
        <p>Reading room hours are posted on the notice board. Help desk 8 am to 8 pm, Monday to Saturday.</p>
        <p><a href="mailto:hello@studyophelia.example">hello@studyophelia.example</a></p>
      </section>
    </div>

    <div class="footer__base">
      <p>&copy; 2026 StudyOphelia. Designed and built by StudyOphelia.</p>
      <a href="#top">Back to top</a>
    </div>
  </footer>
</body>
</html>
