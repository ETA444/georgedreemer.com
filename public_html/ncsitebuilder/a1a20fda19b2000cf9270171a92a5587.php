<!DOCTYPE html>
<html lang="en">
<head>
	<script type="text/javascript">
	window._spDefer = {
		queue: [],
		ready: false,
		add: function(fn) {
			if (this.ready) { fn(); }
			else { this.queue.push(fn); }
		},
		done: function() {
			this.ready = true;
			var fns = this.queue;
			this.queue = [];
			for (var i = 0; i < fns.length; i++) { fns[i](); }
		}
	};
	</script>
			<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title><?php echo htmlspecialchars((isset($seoTitle) && $seoTitle !== "") ? $seoTitle : "George Dreemer — Data Scientist, Developer & Entrepreneur"); ?></title>
	<base href="{{base_url}}" />
	<?php echo isset($sitemapUrls) ? (generateCanonicalUrl($sitemapUrls)."\n") : ""; ?>	
	
				<meta name="keywords" content="<?php echo htmlspecialchars((isset($seoKeywords) && $seoKeywords !== "") ? $seoKeywords : "index,html"); ?>" />
			
	<!-- Facebook Open Graph -->
						<!-- Facebook Open Graph end -->

			<?php if (empty($wbWhitelabel)): ?>	<meta name="generator" content="Site.pro Builder" />
	<?php else: ?>	<meta name="generator" content="Website Builder" />
	<?php endif; ?>			<link href="css/common-bundle.css?ts=4192adf95259329958a63cb30e27f113" rel="preload" type="text/css" as="style" onload="this.onload=null;this.rel=&#039;stylesheet&#039;" />
	<link href="css/a1a20fda19b2000cf9270171a92a5587-bundle.css?ts=4192adf95259329958a63cb30e27f113" rel="preload" type="text/css" id="wb-page-stylesheet" as="style" onload="this.onload=null;this.rel=&#039;stylesheet&#039;" />
	<ga-code/><!-- Global: identity & crawling -->
<meta name="author" content="George Dreemer">
<meta name="robots" content="max-image-preview:large, max-snippet:-1">

<!-- Global: appearance -->
<meta name="color-scheme" content="dark light">
<meta name="theme-color" content="#000000" media="(prefers-color-scheme: dark)">
<meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
<meta name="format-detection" content="telephone=no">

<!-- Global: social -->
<meta property="og:site_name" content="George Dreemer">
<meta property="og:locale" content="en_US">
<meta name="twitter:site" content="@444eta">
<meta name="twitter:creator" content="@444eta">
<meta name="twitter:label1" content="Role">
<meta name="twitter:data1" content="Data Scientist &amp; Developer">
<meta name="twitter:label2" content="Open to">
<meta name="twitter:data2" content="Data, ML &amp; AI roles · Dubai, UAE">

<!-- Global: icons -->
<link rel="icon" type="image/png" href="/favicon/favicon-96x96.png?v=20261124" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/favicon/favicon.svg?v=20261124" />
<link rel="shortcut icon" href="/favicon/favicon.ico?v=20261124" />
<link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png?v=20261124" />
<meta name="apple-mobile-web-app-title" content="ETA!" />
<link rel="manifest" href="/favicon/site.webmanifest?v=20261124" />
	<script type="text/javascript">
	window.useTrailingSlashes = false;
	window.disableRightClick = false;
	window.currLang = 'en';
</script>
	<!-- Core document setup -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

<!-- SEO -->
<title>George Dreemer — Data Scientist, Developer &amp; Entrepreneur</title>
<meta name="description" content="Data scientist, developer and serial entrepreneur with work experience in all things data,  programming, and web3. Explore his skills, projects, certifications and awards.">
<link rel="canonical" href="https://georgedreemer.com/">
<!-- i18n:hreflang:start -->
<link rel="alternate" hreflang="en" href="https://georgedreemer.com/">
<link rel="alternate" hreflang="nl" href="https://georgedreemer.com/nl/">
<link rel="alternate" hreflang="fr" href="https://georgedreemer.com/fr/">
<link rel="alternate" hreflang="de" href="https://georgedreemer.com/de/">
<link rel="alternate" hreflang="he" href="https://georgedreemer.com/he/">
<link rel="alternate" hreflang="ar" href="https://georgedreemer.com/ar/">
<link rel="alternate" hreflang="bg" href="https://georgedreemer.com/bg/">
<link rel="alternate" hreflang="ru" href="https://georgedreemer.com/ru/">
<link rel="alternate" hreflang="zh-Hans" href="https://georgedreemer.com/zh/">
<link rel="alternate" hreflang="x-default" href="https://georgedreemer.com/">
<!-- i18n:hreflang:end -->
<link rel="alternate" type="text/markdown" href="https://georgedreemer.com/index.md">
<link rel="describedby" href="https://georgedreemer.com/llms.txt">

<!-- Social sharing -->
<meta property="og:type" content="profile">
<meta property="og:url" content="https://georgedreemer.com/">
<meta property="og:title" content="George Dreemer — Data Scientist, Developer &amp; Entrepreneur">
<meta property="og:description" content="Data scientist, developer and serial entrepreneur with work experience in all things data,  programming, and web3. Explore his skills, projects, certifications and awards.">
<meta property="og:image" content="https://georgedreemer.com/public_img/general/ogimages/georgedreemer-v1.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Visual showcase of George Dreemer's works">
<meta name="twitter:image:alt" content="Visual showcase of George Dreemer's works">
<meta property="profile:first_name" content="George">
<meta property="profile:last_name" content="Dreemer">
<meta property="profile:username" content="georgedreemer">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="George Dreemer — Data Scientist, Developer &amp; Entrepreneur">
<meta name="twitter:description" content="Data scientist, developer and serial entrepreneur with work experience in all things data,  programming, and web3. Explore his skills, projects, certifications and awards.">
<meta name="twitter:image" content="https://georgedreemer.com/public_img/general/ogimages/georgedreemer-v1.png">

<!-- Structured data -->
<script data-custom-script="true" type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": [
          "WebPage",
          "ProfilePage"
        ],
        "@id": "https://georgedreemer.com/#webpage",
        "url": "https://georgedreemer.com/",
        "name": "George Dreemer — Data Scientist, Developer and Entrepreneur",
        "description": "Data scientist, developer and serial entrepreneur with work experience in all things data,  programming, and web3. Explore his skills, projects, certifications and awards.",
        "isPartOf": {
          "@id": "https://georgedreemer.com/#website"
        },
        "about": {
          "@id": "https://georgedreemer.com/#person"
        },
        "mainEntity": {
          "@id": "https://georgedreemer.com/#person"
        },
        "primaryImageOfPage": {
          "@type": "ImageObject",
          "url": "https://georgedreemer.com/public_img/general/ogimages/georgedreemer-v1.png",
          "width": 1200,
          "height": 630
        },
        "inLanguage": "en"
      },
      {
        "@type": "WebSite",
        "@id": "https://georgedreemer.com/#website",
        "url": "https://georgedreemer.com",
        "name": "George Dreemer",
        "description": "Personal portfolio and brand hub of George Dreemer — data scientist, developer, and entrepreneur.",
        "publisher": {
          "@id": "https://georgedreemer.com/#person"
        }
      },
      {
        "@type": "Person",
        "@id": "https://georgedreemer.com/#person",
        "name": "George Dreemer",
        "url": "https://georgedreemer.com",
        "image": {
          "@type": "ImageObject",
          "url": "https://georgedreemer.com/public_img/general/ogimages/georgedreemer-v1.png",
          "width": 1200,
          "height": 630
        },
        "jobTitle": "Data Scientist & Developer",
        "description": "Data scientist, developer, and entrepreneur. Creator of DataSafari, founder of CryptoPandemic. MSc in Marketing Analytics & Data Science, University of Groningen; BA in Marketing & Business, Hampshire College.",
        "alumniOf": [
          {
            "@type": "CollegeOrUniversity",
            "@id": "https://www.rug.nl/#organization",
            "name": "University of Groningen",
            "url": "https://www.rug.nl"
          },
          {
            "@type": "CollegeOrUniversity",
            "@id": "https://www.hampshire.edu/#organization",
            "name": "Hampshire College",
            "url": "https://www.hampshire.edu"
          }
        ],
        "hasCredential": [
          {
            "@type": "EducationalOccupationalCredential",
            "name": "MSc Marketing Analytics & Data Science",
            "credentialCategory": "degree",
            "educationalLevel": "Master's degree",
            "recognizedBy": {
              "@id": "https://www.rug.nl/#organization"
            }
          },
          {
            "@type": "EducationalOccupationalCredential",
            "name": "BA Marketing & Business",
            "credentialCategory": "degree",
            "educationalLevel": "Bachelor's degree",
            "recognizedBy": {
              "@id": "https://www.hampshire.edu/#organization"
            }
          },
          {
            "@type": "EducationalOccupationalCredential",
            "name": "Professional Data Scientist",
            "credentialCategory": "certificate",
            "url": "https://www.datacamp.com/completed/statement-of-accomplishment/track/61c10c7c89eda0525178ea565d88fce131b33597",
            "recognizedBy": {
              "@type": "Organization",
              "name": "DataCamp",
              "url": "https://www.datacamp.com"
            }
          },
          {
            "@type": "EducationalOccupationalCredential",
            "name": "Associate Data Scientist",
            "credentialCategory": "certificate",
            "url": "https://www.datacamp.com/completed/statement-of-accomplishment/track/c9819562725564e717c762be83bee6db7dc90bf4",
            "recognizedBy": {
              "@type": "Organization",
              "name": "DataCamp",
              "url": "https://www.datacamp.com"
            }
          },
          {
            "@type": "EducationalOccupationalCredential",
            "name": "TOEFL iBT",
            "credentialCategory": "test score credential",
            "recognizedBy": {
              "@type": "Organization",
              "name": "Educational Testing Service",
              "url": "https://www.ets.org"
            }
          },
          {
            "@type": "EducationalOccupationalCredential",
            "name": "C1 Advanced (CAE)",
            "credentialCategory": "certificate",
            "recognizedBy": {
              "@type": "Organization",
              "name": "Cambridge Assessment English",
              "url": "https://www.cambridgeenglish.org"
            }
          }
        ],
        "award": [
          "Valley Venture Mentor's Startup Accelerator Award",
          "Harold Grinspoon Foundation's Recognition Award of Entrepreneurial Spirit",
          "Israeli-Bulgarian Institute's National Essay Award — Rescue of the Bulgarian Jews during WW II",
          "Rotary International's RYLA Award (RYLArian)",
          "Rotary International's RYLA Debate Winner Award"
        ],
        "memberOf": [
          {
            "@type": "Organization",
            "name": "Rotary International"
          },
          {
            "@type": "Organization",
            "name": "UMass Amherst Entrepreneurship Club"
          },
          {
            "@type": "Organization",
            "name": "Berthiaume Center for Entrepreneurship"
          },
          {
            "@type": "Organization",
            "name": "Seed Fund for Innovation"
          },
          {
            "@type": "Organization",
            "name": "Giving Back Den Haag"
          }
        ],
        "knowsAbout": [
          "Python",
          "R",
          "SQL",
          "JavaScript",
          "HTML",
          "CSS",
          "PHP",
          "Data Science",
          "Machine Learning",
          "Data Engineering",
          "Marketing Analytics",
          "Statistical Modeling",
          "Causal Inference",
          "Churn Modeling",
          "Text Mining",
          "Time-Series Analysis",
          "Cluster Analysis",
          "Stata",
          "SPSS",
          "Full-Stack Web Development",
          "Open Source Software",
          "Web3 Marketing",
          "Solana Analytics",
          "Entrepreneurship",
          "Creative Direction",
          "Graphic Design",
          "Video Editing",
          "Adobe Illustrator",
          "Adobe Photoshop",
          "Adobe After Effects",
          "Affinity Studio",
          "DaVinci Resolve",
          "ComfyUI",
          "Stable Diffusion",
          "Google AI Studio",
          "MCP",
          "n8n"
        ],
        "knowsLanguage": [
          {
            "@type": "Language",
            "name": "English"
          },
          {
            "@type": "Language",
            "name": "Bulgarian"
          },
          {
            "@type": "Language",
            "name": "Dutch"
          },
          {
            "@type": "Language",
            "name": "Russian"
          },
          {
            "@type": "Language",
            "name": "Hebrew"
          }
        ],
        "sameAs": [
          "https://github.com/ETA444",
          "https://www.linkedin.com/in/georgedreemer",
          "https://x.com/444eta",
          "https://www.dreemer.xyz",
          "https://www.eta444.com"
        ],
        "worksFor": [
          {
            "@type": "Organization",
            "@id": "https://georgedreemer.com/work/dreemcorp#organization",
            "name": "DREEMCORP",
            "url": "https://dreemcorp.com",
            "description": "Creative studio and venture lab behind DataSafari, CryptoPandemic, and SkipSchoolMakeMoney."
          },
          {
            "@type": "Organization",
            "@id": "https://georgedreemer.com/work/cryptopandemic#organization",
            "name": "CryptoPandemic",
            "url": "https://cryptopandemic.com",
            "description": "Web3 brand studio combining on-chain analytics with creative storytelling for Solana projects."
          }
        ]
      }
    ]
  }
</script>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">

<!-- Styles -->
<!-- Global -->
<link rel="stylesheet" href="css/tokens.css">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/layout.css">
<link rel="stylesheet" href="css/sitebuilder-overrides.css?v=19">

<!-- Components -->
<link rel="stylesheet" href="css/components/fade-in.css">
<link rel="stylesheet" href="css/components/section-label.css">
<link rel="stylesheet" href="css/components/site-shell.css?v=8">
<link rel="stylesheet" href="css/components/hero.css?v=6">

<link rel="stylesheet" href="css/components/context-block.css">
<link rel="stylesheet" href="css/components/stack-badge.css">
<link rel="stylesheet" href="css/components/works-card-index.css">
<link rel="stylesheet" href="css/components/degree-card.css">
<link rel="stylesheet" href="css/components/credential-card.css">

<!-- Third-party scripts -->
<script data-custom-script="true" src="https://unpkg.com/lucide@1.72.0/dist/umd/lucide.js" defer></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Page behavior -->
<script data-custom-script="true" type="module" src="js/pages/index.js?v=12"></script>	
	<!--[if lt IE 9]>
	<script src="js/html5shiv.min.js"></script>
	<![endif]-->

		<script type="text/javascript">
		window._spDefer.add(function() {
<?php $wb_form_send_success = popSessionOrGlobalVar("wb_form_send_success"); ?>
<?php if (($wb_form_send_state = popSessionOrGlobalVar("wb_form_send_state"))) { ?>
	<?php if (($wb_form_popup_mode = popSessionOrGlobalVar("wb_form_popup_mode")) && (isset($wbPopupMode) && $wbPopupMode)) { ?>
		if (window !== window.parent && window.parent.postMessage) {
			var data = {
				event: "wb_contact_form_sent",
				data: {
					state: "<?php echo str_replace('"', '\"', $wb_form_send_state); ?>",
					type: "<?php echo $wb_form_send_success ? "success" : "danger"; ?>"
				}
			};
			window.parent.postMessage(data, "<?php echo str_replace('"', '\"', popSessionOrGlobalVar("wb_target_origin")); ?>");
		}
	<?php $wb_form_send_success = false; $wb_form_send_state = null; $wb_form_popup_mode = false; ?>
	<?php } else { ?>
		wb_show_alert("<?php echo str_replace(array('"', "\r", "\n"), array('\"', "", "<br/>"), $wb_form_send_state); ?>", "<?php echo $wb_form_send_success ? "success" : "danger"; ?>");
	<?php } ?>
<?php } ?>
});    </script>
</head>


<body class="site site-lang-en<?php if (isset($wbPopupMode) && $wbPopupMode) echo ' popup-mode'; ?> " <?php ?>><main class="main-content" role="main" data-page="index">
    <!-- == Hero ============================================ -->
    <section class="hero" id="hero" aria-labelledby="hero-title">
      <h1 class="hero__title" id="hero-title">
        George Dreemer — Data Scientist, Developer and Entrepreneur
      </h1>

      <p class="hero__motto" data-hero-motto>
        <span class="hero__line">
          <span class="hero__sr">Excellence through action.</span>
          <span aria-hidden="true">
            <span class="hero__done">Excellence through action.</span><span class="hero__cursor"></span><span class="hero__rest"></span>
          </span>
        </span>
        <span class="hero__line hero__line--soft">
          <span class="hero__sr">Creatio Perpetua.</span>
          <span aria-hidden="true">
            <span class="hero__done">Creatio Perpetua.</span><span class="hero__cursor"></span><span class="hero__rest"></span>
          </span>
        </span>
      </p>

      <a class="hero__scroll" href="#intro">
        <span>Scroll to explore</span>
        <span class="hero__scroll-arrow" aria-hidden="true">↓</span>
      </a>
    </section>

    <!-- == Intro =============================================== -->
    <section id="intro" data-nav="Intro" aria-label="Intro" class="fade-in">
      <div class="context-block">
        <p>
          George Dreemer is a serial entrepreneur working across full-stack
          development, data science, and web3. His ventures range from an
          open-source Python library and a knowledge-first social network to
          an underground streetwear brand with thousands of fans.
        </p>
        <p>
          That range is reflected in his toolkit: multi-language development,
          statistical modelling and machine learning, alongside years of
          hands-on work with Adobe, e-commerce platforms, and marketing
          analytics. He connects the technical build with the product, brand,
          and business around it.
        </p>
        <p>
          His education spans Europe and the US, with an MSc in Marketing
          Analytics &amp; Data Science and a BA in Marketing &amp; Business. Completed
          tracks and certificates from DataCamp, Google, and research-training
          programmes complement that foundation.
        </p>
      </div>
    </section>

    <div class="stack-grid">
      <!-- == Stack + Languages =============================== -->
      <section class="fade-in" id="stack" data-nav="Stack" aria-label="Stack">
        <div class="section-label" style="padding-bottom: 1em">
          <h2 class="section-label__text">Stack</h2>
          <span class="section-label__line" aria-hidden="true"></span>
        </div>

        <div data-nav="Stack" aria-label="Stack"></div>

        <div class="stack-grid">
          <!-- ── Code ──────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Code</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/python/3776ab" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Python</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/r/276dc3" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">R</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/php/777bb4" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">PHP</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/javascript" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">JavaScript</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/html5/e34f26" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">HTML</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/css/1572b6" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">CSS</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/gnubash/4eaa25" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Bash / Zsh</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/ruby/cc342d" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Ruby</span>
              </li>
              <li class="stack-badge">
                <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 24 24" width="18" height="18" aria-hidden="true">
                  <!-- Top ellipse (lighter) -->
                  <ellipse cx="12" cy="6" rx="7" ry="2.5" fill="#0078d4"></ellipse>
                  <!-- Middle band -->
                  <path d="M5 8.5v4c0 1.38 3.13 2.5 7 2.5s7-1.12 7-2.5v-4c0 1.38-3.13 2.5-7 2.5S5 9.88 5 8.5z" fill="#005a9e"></path>
                  <!-- Bottom band -->
                  <path d="M5 13.5v3c0 1.38 3.13 2.5 7 2.5s7-1.12 7-2.5v-3c0 1.38-3.13 2.5-7 2.5S5 14.88 5 13.5z" fill="#00457a"></path>
                  <!-- Side outline for depth -->
                  <path d="M5 6.5v9c0 1.38 3.13 2.5 7 2.5s7-1.12 7-2.5v-9" fill="none" stroke="#00355a" stroke-width="1.2"></path>
                </svg>
                <span class="stack-badge__name">SQL</span>
              </li>
              <li class="stack-badge">
                <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 24 24" width="18" height="18" aria-hidden="true">
                  <!-- Background rounded square -->
                  <rect x="3" y="3" width="18" height="18" rx="4" fill="#1f5f8b"></rect>
                  <!-- Stylized "S" made of bars -->
                  <path d="M7 8h10a2 2 0 0 1 0 4H9a2 2 0 0 0 0 4h8" fill="none" stroke="#4dc2a8" stroke-width="2.2" stroke-linecap="round"></path>
                </svg>
                <span class="stack-badge__name">Stata</span>
              </li>
            </ul>
          </div>

          <!-- ── Python Libraries ──────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Python Libraries</h3>
            <ul class="stack-group__items">
              <!-- Core Data -->
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/pandas/150458" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">pandas</span>
              </li>

              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/numpy/013243" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">NumPy</span>
              </li>

              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/scipy/8caae6" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">SciPy</span>
              </li>

              <!-- ML -->
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/scikitlearn/f7931e" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">scikit-learn</span>
              </li>

              <!-- scikit-optimize: drawn mark (no official icon) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%230b2a4a%22/%3E%3Cg%20fill=%22none%22%20stroke=%22%233499cd%22%20stroke-width=%2214%22%3E%3Cellipse%20cx=%22120%22%20cy=%22124%22%20rx=%2286%22%20ry=%2262%22/%3E%3Cellipse%20cx=%22128%22%20cy=%22126%22%20rx=%2252%22%20ry=%2236%22%20stroke=%22%237cc4ea%22/%3E%3C/g%3E%3Ccircle%20cx=%22136%22%20cy=%22128%22%20r=%2217%22%20fill=%22%23f7931e%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">scikit-optimize</span>
              </li>
              <!-- category-encoders: drawn mark (no official icon) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%233a1410%22/%3E%3Cg%20fill=%22%23ee4c2c%22%3E%3Crect%20x=%2244%22%20y=%2252%22%20width=%2240%22%20height=%2240%22%20rx=%228%22/%3E%3Crect%20x=%22100%22%20y=%22100%22%20width=%2240%22%20height=%2240%22%20rx=%228%22/%3E%3Crect%20x=%22156%22%20y=%22148%22%20width=%2240%22%20height=%2240%22%20rx=%228%22/%3E%3C/g%3E%3Cg%20fill=%22none%22%20stroke=%22%23f59a85%22%20stroke-width=%228%22%3E%3Crect%20x=%22104%22%20y=%2256%22%20width=%2232%22%20height=%2232%22%20rx=%226%22/%3E%3Crect%20x=%22160%22%20y=%2256%22%20width=%2232%22%20height=%2232%22%20rx=%226%22/%3E%3Crect%20x=%2248%22%20y=%22104%22%20width=%2232%22%20height=%2232%22%20rx=%226%22/%3E%3Crect%20x=%22160%22%20y=%22104%22%20width=%2232%22%20height=%2232%22%20rx=%226%22/%3E%3Crect%20x=%2248%22%20y=%22152%22%20width=%2232%22%20height=%2232%22%20rx=%226%22/%3E%3Crect%20x=%22104%22%20y=%22152%22%20width=%2232%22%20height=%2232%22%20rx=%226%22/%3E%3C/g%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">category-encoders</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/pytorch" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">PyTorch</span>
              </li>

              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/huggingface/ffd21e" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Hugging Face Hub</span>
              </li>

              <!-- Matplotlib: official mark (svg-logos) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221em%22%20height=%221em%22%20viewBox=%220%200%20256%20256%22%3E%3Cpath%20fill=%22%23fff%22%20d=%22M128%20254.617c69.928%200%20126.617-56.689%20126.617-126.617S197.928%201.383%20128%201.383A126.617%20126.617%200%200%200%201.383%20128c0%2069.928%2056.689%20126.617%20126.617%20126.617%22/%3E%3Cpath%20fill=%22%2311557c%22%20d=%22M128%200A128%20128%200%200%200%200%20128c0%2070.692%2057.308%20128%20128%20128s128-57.308%20128-128S198.692%200%20128%200m0%202.767c69.164%200%20125.233%2056.069%20125.233%20125.233S197.164%20253.233%20128%20253.233S2.767%20197.164%202.767%20128A125.233%20125.233%200%200%201%20128%202.767%22/%3E%3Cpath%20fill=%22%23858585%22%20d=%22M128.011%20253.715c.168%200%20.308.12.34.278l.008.07v.552a.347.347%200%200%201-.688.07l-.007-.07v-.552c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-89.383.128a.347.347%200%200%201%20.541.429l-.05.063l-.385.385a.347.347%200%200%201-.541-.428l.05-.063zm178.275%200a.35.35%200%200%201%20.429-.05l.062.05l.386.386a.347.347%200%200%201-.428.541l-.063-.05l-.386-.385a.347.347%200%200%201%200-.492m-176.738-1.537a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm175.201%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-87.355-.764c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-86.31-.772a.347.347%200%200%201%20.542.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm172.128%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m-85.818-1.402c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-84.772-.135a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm169.053%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-167.516-1.537a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm165.98%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-82.745-.501c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-81.699-1.036a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm162.907%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m-81.208-1.138c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-80.162-.399a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm159.833%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-79.67-1.774c.167%200%20.307.119.34.277l.007.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m-78.626.237a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm156.76%200a.35.35%200%200%201%20.428-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492M50.922%20204.6a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm153.685%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-76.597-.874c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-75.551-.662a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm150.611%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-75.06-1.511c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07V201.9c0-.191.155-.347.347-.347m73.524-.026a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-147.538%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm1.537-1.537a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm144.464%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-71.987-.61c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m70.45-.927a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m-141.39%200a.347.347%200%200%201%20.54.429l-.05.062l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm70.94-1.247c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-69.404-.29a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm138.317%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-68.913-1.883c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m67.376.346a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-135.243%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm133.706-1.536a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m-132.17%200a.347.347%200%200%201%20.542.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm66.331-.984c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m64.302-.553a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-129.095%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm64.793-1.62c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m62.766.083a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-126.022%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm124.485-1.537a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m-122.948%200a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm61.72-.72a.35.35%200%200%201%20.34.278l.007.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m59.69-.817a.35.35%200%200%201%20.43-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m-119.874%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm60.183-1.356c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m-58.646-.18a.347.347%200%200%201%20.541.428l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm116.801%200a.35.35%200%200%201%20.429-.05l.062.05l.737.736a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-115.263-1.54a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm113.727%200a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-56.618-.456c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-55.572-1.08a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm110.653%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m-55.08-1.093a.35.35%200%200%201%20.34.277l.007.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-54.036-.444a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm107.58%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-53.545-1.73c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-52.498.193a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm104.506%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-1.537-1.537a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m-101.433%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm50.962-.829c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-49.425-.708a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.542-.428l.05-.063zm98.359%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m-48.934-1.465c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-47.888-.072a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm95.285%200a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-93.748-1.537a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm92.211%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-45.86-.565c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m44.323-.971a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m-89.137%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm44.814-1.202c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m42.786-.335a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-86.063%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm43.277-1.839c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V169.3c0-.192.155-.348.347-.348m41.25.302a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-82.99%200a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm81.453-1.537a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m-79.917%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm40.204-.938c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-38.667-.599a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm76.843%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-38.176-1.574c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-37.13.037a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm73.77%200a.35.35%200%200%201%20.428-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-72.233-1.537a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm70.695%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-35.102-.674c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-34.056-.862a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm67.621%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-33.565-1.311c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-32.52-.226a.347.347%200%200%201%20.542.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm64.548%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.738-.737a.347.347%200%200%201%200-.491m-63.01-1.537a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm61.474%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-30.492-.41c.168%200%20.308.118.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-29.446-1.127a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm58.4%200a.35.35%200%200%201%20.43-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m-28.954-1.047c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m-27.909-.49a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm55.327%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-27.418-1.684c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m25.881.147a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-52.253%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm50.716-1.536a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m-49.179%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm24.835-.784c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m22.807-.753a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-46.105%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm23.298-1.42c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m21.27-.117a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-43.031%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm41.495-1.537a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m-39.958%200a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm20.224-.52c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-18.688-1.017a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm36.885%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m-18.197-1.156c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-17.15-.38a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm33.81%200a.35.35%200%200%201%20.428-.05l.063.05l.737.736a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-16.66-1.794c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-15.614.256a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm30.737%200a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-29.2-1.536a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm27.663%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m-13.586-.893c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-12.54-.644a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm24.59%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-12.05-1.53c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-11.003-.007a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm21.516%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-19.98-1.537a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm18.443%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m-8.976-.63c.168%200%20.308.12.34.278l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m-7.93-.907a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.542-.428l.05-.063zm15.369%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m-7.439-1.266c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-6.393-.27a.347.347%200%200%201%20.541.428l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm12.295%200a.35.35%200%200%201%20.429-.05l.062.05l.737.736a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m-5.902-1.903c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-4.856.365a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm9.221%200a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m-7.684-1.536a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm6.147%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m-2.828-1.002c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m1.291-.535a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m-3.073%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm1.782-2.681c.168%200%20.308.119.34.277l.008.07v.203l.144-.143a.35.35%200%200%201%20.428-.05l.063.05a.35.35%200%200%201%20.05.428l-.05.063l-.145.143l.205.001c.167%200%20.308.12.34.278l.007.07c0%20.167-.12.308-.277.34l-.07.007h-.205l.145.144a.35.35%200%200%201%20.05.428l-.05.063a.35.35%200%200%201-.429.05l-.062-.05l-.145-.144v.204a.346.346%200%200%201-.277.34l-.07.007a.35.35%200%200%201-.34-.277l-.007-.07l-.001-.204l-.143.144a.35.35%200%200%201-.429.05l-.062-.05a.35.35%200%200%201-.05-.428l.05-.063l.143-.145l-.203.001a.35.35%200%200%201-.34-.277l-.007-.07c0-.168.119-.308.277-.34l.07-.008h.203l-.143-.144a.35.35%200%200%201-.05-.428l.05-.063a.35.35%200%200%201%20.428-.05l.063.05l.143.143v-.203c0-.168.12-.308.278-.34zM4.125%20127.656a.347.347%200%200%201%20.07.688l-.07.007H3.083a.347.347%200%200%201-.07-.688l.07-.007zm187.958%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-107.54%200a.347.347%200%200%201%20.07.688l-.07.007H83.5a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007H76.98a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007H70.46a.347.347%200%200%201-.07-.688l.07-.007zm15.214%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-17.388%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm56.51%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.173%200a.347.347%200%200%201%20.07.688l-.07.007H90.02a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-30.428%200a.347.347%200%200%201%20.07.688l-.07.007H57.42a.347.347%200%200%201-.07-.688l.07-.007zm60.857%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-65.203%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm190.131%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-244.467%200a.347.347%200%200%201%20.07.688l-.07.007H7.43a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007H9.603a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007H13.95a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007H20.47a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007H40.03a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm81.459%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-77.113%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm81.46%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007H178a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm63.03%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm-60.857%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm64.713%200a.347.347%200%200%201%20.07.688l-.07.007h-.552a.347.347%200%200%201-.07-.688l.07-.007zm-60.366%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-91.285%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm93.458%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.043a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm2.173%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-240.12%200a.347.347%200%200%201%20.07.688l-.07.007H1.4a.347.347%200%200%201-.07-.688l.07-.007zm123.886%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-2.174%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm-117.365%200a.347.347%200%200%201%20.07.688l-.07.007H5.256a.347.347%200%200%201-.07-.688l.07-.007zm45.642%200a.347.347%200%200%201%20.07.688l-.07.007h-1.042a.347.347%200%200%201-.07-.688l.07-.007zm78.098-2.172a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-4.547%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m2.52-1.044a.35.35%200%200%201%20.34.278l.007.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m3.564-.493a.347.347%200%200%201%20.541.429l-.05.062l-.736.738a.347.347%200%200%201-.542-.429l.05-.063zm-7.621%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m4.056-1.68c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-5.593.143a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m10.695%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm1.537-1.537a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm-13.769%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m7.13-.78c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-8.667-.756a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m16.843%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm-8.176-1.417c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m9.713-.12a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-19.917%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m21.454-1.537a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-22.99%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m11.74-.516c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-13.277-1.021a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m26.063%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-12.786-1.153c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-14.814-.384a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m29.137%200a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm-14.323-1.79c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-16.35.253a.35.35%200%200%201%20.428-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m32.21%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm1.537-1.537a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm-35.285%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m17.888-.889c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-19.425-.647a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m38.359%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm-18.934-1.526c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07V107.4c0-.192.155-.347.347-.347m-20.961-.011a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m41.432%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-42.97-1.537a.35.35%200%200%201%20.43-.05l.062.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m44.507%200a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-22.008-.626c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-24.035-.91a.35.35%200%200%201%20.428-.05l.063.05l.737.736a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m47.58%200a.347.347%200%200%201%20.54.428l-.05.062l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-23.545-1.263c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m25.081-.275a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm-50.653%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m25.572-1.898c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-27.109.361a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m53.727%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm-55.264-1.536a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m56.8%200a.347.347%200%200%201%20.542.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm-28.154-.999c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m29.692-.538a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm-59.875%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m30.183-1.635c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m31.229.098a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-62.948%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m64.485-1.537a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-66.022%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m33.256-.735c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V94.36c0-.192.155-.348.347-.348m34.302-.802a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-69.095%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m34.793-1.371c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m35.84-.166a.347.347%200%200%201%20.54.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm-72.17%200a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m73.706-1.537a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm-75.243%200a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m37.867-.47c.168%200%20.308.118.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m38.913-1.066a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm-78.317%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m39.404-1.108c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-40.94-.43a.35.35%200%200%201%20.428-.05l.063.05l.737.738a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m81.39%200a.347.347%200%200%201%20.54.43l-.049.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-40.45-1.743c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m41.987.207a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-84.464%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-1.537-1.537a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m87.537%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-43.523-.844c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m45.06-.693a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.542-.428l.05-.063zm-90.611%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m45.551-1.48c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V81.32c0-.192.155-.347.347-.347m-47.088-.057a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m93.685%200a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm-95.222-1.537a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m96.759%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm-48.134-.58c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m49.67-.956a.347.347%200%200%201%20.542.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm-99.832%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m50.162-1.217c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-51.699-.32a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m102.907%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zM128.01%2074.45c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m52.745.317a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-105.98%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m-1.537-1.537a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m109.053%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-54.28-.953c.167%200%20.307.119.34.277l.007.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m55.817-.584a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm-112.127%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m56.31-1.59a.35.35%200%200%201%20.34.278l.007.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m57.354.053a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm-115.2%200a.35.35%200%200%201%20.428-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m116.737-1.537a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.063zm-118.275%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m59.383-.689c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m60.429-.847a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zm-121.349%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m60.92-1.326c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-62.457-.211a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.738-.737a.347.347%200%200%201%200-.491m124.423%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm1.537-1.537a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-127.496%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m63.993-.426c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m65.04-1.11a.347.347%200%200%201%20.54.428l-.05.062l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-130.57%200a.35.35%200%200%201%20.428-.05l.063.05l.737.736a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m65.53-1.063c.168%200%20.308.119.34.277l.008.07V62.8a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m66.576-.475a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm-133.643%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m67.067-1.699c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-68.604.162a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m136.717%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zM57.87%2057.863a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m139.791%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm-69.65-.8c.168%200%20.308.12.34.278l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07V57.41c0-.192.155-.347.347-.347m-71.678-.737a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m142.865%200a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.541-.429l.05-.062zM128.01%2054.89c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-73.214-.101a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m145.938%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zM53.26%2053.252a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m149.012%200a.347.347%200%200%201%20.54.428l-.05.063l-.736.737a.347.347%200%200%201-.541-.428l.05-.063zm-74.26-.535c.167%200%20.307.119.34.277l.007.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m-76.29-1.002a.35.35%200%200%201%20.43-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m152.086%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-75.797-1.171c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-77.825-.366a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m155.16%200a.347.347%200%200%201%20.54.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zM128.01%2048.37c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-79.362.271a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.542l-.063-.05l-.737-.737a.347.347%200%200%201%200-.492m158.233%200a.347.347%200%200%201%20.541.429l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.05-.063zm1.537-1.536a.347.347%200%200%201%20.541.428l-.05.063l-.737.737a.347.347%200%200%201-.54-.429l.049-.062zm-161.307%200a.35.35%200%200%201%20.429-.05l.063.05l.737.737a.347.347%200%200%201-.429.54l-.063-.05l-.737-.736a.347.347%200%200%201%200-.491m80.9-.908c.167%200%20.307.119.34.277l.007.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-82.437-.63a.35.35%200%200%201%20.429-.05l.063.05l.737.738a.347.347%200%200%201-.429.54l-.063-.049l-.737-.737a.347.347%200%200%201%200-.491m164.38%200a.347.347%200%200%201%20.542.43l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-81.944-1.544c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V44.37c0-.192.155-.348.347-.348m-83.972.008a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.429.541l-.062-.05l-.737-.737a.347.347%200%200%201%200-.491m167.454%200a.347.347%200%200%201%20.54.428l-.049.063l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm1.536-1.537a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.541-.428l.05-.063zm-170.527%200a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.491m85.51-.644c.167%200%20.307.119.34.277l.007.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m-87.047-.893a.35.35%200%200%201%20.428-.05l.063.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.737a.347.347%200%200%201%200-.49m173.601%200a.347.347%200%200%201%20.542.429l-.05.062l-.737.737a.347.347%200%200%201-.542-.428l.05-.063zm-86.555-1.28c.168%200%20.308.118.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m-88.583-.257a.35.35%200%200%201%20.429-.05l.062.05l.737.737a.347.347%200%200%201-.428.541l-.063-.05l-.737-.736a.347.347%200%200%201%200-.492m176.675%200a.347.347%200%200%201%20.541.429l-.05.063l-.736.737a.347.347%200%200%201-.542-.429l.05-.063zm-88.092-1.917c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07V37.85c0-.192.155-.347.347-.347m-89.769.732a.35.35%200%200%201%20.429-.05l.063.05l.386.385a.347.347%200%200%201-.429.542l-.063-.05l-.386-.386a.347.347%200%200%201%200-.491m179.047%200a.347.347%200%200%201%20.54.428l-.049.063l-.386.386a.347.347%200%200%201-.54-.429l.049-.063zm-89.278-2.906c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V31.33c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V24.81c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.043c0-.191.155-.347.347-.347m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07v-1.042c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V11.77c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V9.596c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.042a.347.347%200%200%201-.688.07l-.007-.07V7.422c0-.192.155-.347.347-.347m0-2.174c.168%200%20.308.12.34.278l.008.07V6.29a.347.347%200%200%201-.688.07l-.007-.07V5.249c0-.192.155-.348.347-.348m0-2.173c.168%200%20.308.119.34.277l.008.07v1.043a.347.347%200%200%201-.688.07l-.007-.07V3.075c0-.192.155-.347.347-.347m0-1.683c.168%200%20.308.119.34.277l.008.07v.552a.347.347%200%200%201-.688.07l-.007-.07v-.552c0-.192.155-.347.347-.347%22/%3E%3Cpath%20fill=%22%23818181%22%20d=%22m126.825%20226.031l1.206.063l.494-.025l.035.694l-.529.025l-1.241-.063zm3.87-.073l.036.694l-1.735.089l-.036-.694zm-6.04-.038l1.734.089l-.035.694l-1.735-.089zm8.21-.073l.036.694l-1.735.089l-.035-.694zm-10.381-.038l1.735.089l-.036.694l-1.735-.089zm12.552-.073l.036.694l-1.735.09l-.036-.695zm-14.723-.038l1.735.089l-.035.694l-1.735-.089zm16.894-.072l.035.694l-1.734.088l-.036-.694zm-19.064-.039l1.735.089l-.036.694l-1.735-.089zm21.186-.18l.11.687l-1.066.168l-.695.035l-.035-.694l.658-.031zm-23.3-.117l1.715.273l-.109.687l-1.715-.274zm25.446-.224l.11.686l-1.716.273l-.11-.686zm-27.592-.118l1.715.273l-.11.687l-1.715-.274zm29.739-.224l.11.686l-1.716.274l-.11-.687zm-31.886-.118l1.716.274l-.11.686l-1.715-.273zm34.032-.224l.11.687l-1.716.273l-.11-.686zm-36.178-.117l1.715.273l-.109.686l-1.715-.273zm38.325-.224l.109.686l-1.716.273l-.109-.686zm-40.472-.118l1.716.273l-.11.686l-1.715-.273zm42.55-.376l.178.671l-1.68.444l-.177-.672zm-44.613-.192l1.68.444l-.178.672l-1.68-.444zm46.715-.364l.177.672l-1.68.444l-.177-.672zm-48.816-.19l1.68.443l-.178.672l-1.68-.444zm50.917-.365l.177.672l-1.68.444l-.177-.672zm-53.018-.19l1.68.443l-.178.672l-1.68-.444zm55.12-.365l.177.672l-1.68.444l-.177-.672zm-57.222-.191l1.68.444l-.178.671l-1.68-.443zm59.323-.364l.177.672l-1.68.444l-.177-.672zm-61.364-.257l.672.26l.947.25l-.177.671l-.983-.261l-.707-.271zm63.358-.51l.248.65l-1.622.62l-.249-.648zm-65.388-.267l1.623.621l-.249.649l-1.622-.621zm67.418-.51l.248.65l-1.622.62l-.249-.648zm-69.447-.267l1.622.621l-.248.649l-1.623-.621zm71.476-.51l.249.65l-1.623.62l-.248-.648zm-73.506-.267l1.622.621l-.248.649l-1.623-.621zm75.536-.51l.249.65l-1.623.62l-.248-.648zm-77.566-.267l1.622.62l-.248.65l-1.622-.621zm79.539-.549l.315.62l-.537.27l-1.095.42l-.248-.65l1.061-.404zm-81.48-.339l1.138.58l.396.152l-.249.649l-.324-.124l-.104-.042l-1.172-.595zm83.417-.645l.315.62l-1.548.786l-.315-.62zm-85.354-.34l1.548.787l-.315.62l-1.548-.787zm87.292-.645l.315.62l-1.549.787l-.315-.62zm-89.23-.34l1.549.788l-.315.62l-1.549-.788zm91.168-.645l.314.62l-1.548.787l-.315-.62zm-93.106-.339l1.55.787l-.316.62l-1.548-.787zm95.043-.645l.315.62l-1.549.786l-.315-.62zm-96.98-.34l1.549.787l-.315.62l-1.549-.787zm98.824-.732l.38.582l-.985.64l-.535.272l-.315-.62l.503-.253zm-100.628-.41l1.455.95l-.38.582l-1.454-.95zm102.449-.777l.38.582l-1.456.948l-.38-.582zm-104.27-.41l1.456.95l-.38.581l-1.455-.949zm106.09-.778l.38.582l-1.455.95l-.38-.583zm-107.91-.409l1.455.949l-.38.582l-1.454-.949zm109.73-.778l.38.582l-1.455.949l-.38-.582zm-111.55-.41l1.455.95l-.38.582l-1.455-.95zm113.371-.777l.38.582l-1.455.949l-.38-.582zm-115.192-.41l1.455.95l-.38.581l-1.454-.948zm116.884-.894l.437.54l-1.352%201.092l-.436-.54zm-118.531-.47l1.351%201.09l-.436.541l-1.352-1.091zm120.222-.896l.437.54l-1.352%201.092l-.436-.54zm-121.913-.47l1.351%201.091l-.436.54l-1.352-1.09zm123.604-.895l.437.54l-1.352%201.092l-.436-.54zm-125.295-.47l1.351%201.09l-.436.541l-1.352-1.091zm126.986-.896l.437.541l-1.352%201.091l-.436-.54zm-128.677-.47l1.351%201.091l-.436.54l-1.352-1.09zm130.368-.895l.437.54l-1.352%201.092l-.437-.54zm-131.973-.51l.552.555l.713.576l-.436.54l-.74-.6l-.58-.58zm133.477-1.008l.492.491l-1.229%201.229l-.49-.492zm-135.014-.53l1.228%201.229l-.491.491l-1.229-1.228zm136.551-1.007l.492.492l-1.229%201.228l-.491-.491zm-138.088-.53l1.228%201.229l-.491.491l-1.229-1.228zm67.867.623l1.349.071l.35-.018l.036.694l-.347.018h-.04l-1.384-.07zm3.87-.058l.035.694l-1.735.089l-.035-.694zm-6.04-.053l1.734.089l-.036.694l-1.734-.09zm8.21-.058l.036.694l-1.735.089l-.036-.694zm-10.381-.053l1.734.089l-.035.693l-1.735-.089zm12.552-.059l.035.694l-1.734.09l-.036-.695zm-14.681-.107l.52.083l1.173.06l-.036.694l-1.209-.064l-.555-.086zm16.798-.174l.107.686l-1.717.267l-.107-.687zm-18.946-.16l1.716.267l-.106.687l-1.717-.267zm80.376-.908l.491.492l-1.228%201.228l-.491-.491zm-59.282.734l.106.686l-1.716.267l-.107-.686zm-23.242-.16l1.717.267l-.107.687l-1.716-.267zm25.39-.174l.106.687l-1.717.266l-.106-.686zm-27.537-.16l1.716.268l-.107.686l-1.716-.267zm-56.491-.77l1.228%201.229l-.491.491l-1.228-1.228zm86.121.515l.177.672l-.88.23l-.853.133l-.107-.687l.819-.125zm-31.703-.263l1.68.442l-.177.672l-1.68-.442zm33.805-.29l.177.672l-1.68.442l-.177-.672zm-35.907-.263l1.68.442l-.177.672l-1.68-.442zm90.383-.705l.491.49l-1.228%201.23l-.491-.492zm-52.374.415l.177.672l-1.68.442l-.177-.672zm-40.11-.264l1.68.443l-.177.672l-1.68-.443zm-51.752-.681l1.228%201.228l-.49.492l-1.23-1.229zm93.964.392l.177.672l-1.68.442l-.177-.672zm-44.244-.359l.935.36l.675.177l-.177.672l-.71-.189l-.972-.371zm46.238-.406l.248.649l-1.622.62l-.248-.649zm49.741-.65l.54.435l-.412.51l-.791.79l-.492-.491l.767-.764zm-98.01.28l1.623.62l-.248.65l-1.623-.622zm-49.093-.864l.834%201.037l.262.261l-.492.492l-.245-.246l-.04-.043l-.86-1.064zm99.392.457l.248.65l-1.622.62l-.248-.65zm-52.328-.37l1.622.62l-.248.65l-1.623-.621zm54.358-.406l.248.649l-1.622.62l-.248-.649zm47.046-.79l.54.437l-1.09%201.352l-.541-.436zm-103.434.42l1.622.62l-.248.65l-1.623-.622zm58.322-.527l.32.618l-1.215.625l-.383.147l-.248-.65l.324-.123l.023-.007zm-104.722-.475l1.092%201.352l-.541.437l-1.091-1.352zm44.513%200l1.543.798l-.319.617l-1.543-.798zm62.14-.523l.319.617l-1.543.798l-.32-.617zm44.545-.586l.541.436l-1.09%201.352l-.541-.436zm-108.615.11l1.543.798l-.32.617l-1.542-.798zm-43.948-.691l1.091%201.351l-.54.437l-1.092-1.352zm109.948.168l.32.617l-1.544.799l-.32-.618zm-67.93-.476l1.542.799l-.319.617l-1.543-.798zm111.91-.803l.54.436l-1.09%201.352l-.541-.436zm-42.101.258l.376.584l-.43.276l-1.118.578l-.32-.617l1.09-.562zm-71.633-.567l1.455.949l-.38.582l-1.455-.95zm-41.56-.271l1.092%201.351l-.54.437l-1.092-1.352zm115.02-.34l.376.584l-1.46.942l-.376-.584zm41.638-.772l.541.437l-1.09%201.352l-.541-.437zm-116.918.195l1.455.95l-.38.581l-1.455-.949zM48.8%20185.86l1.091%201.351l-.54.437l-1.092-1.352zm118.212.174l.376.584l-1.46.941l-.377-.584zm-78.928-.588l1.455.95l-.38.582l-1.454-.95zm119.982-.744l.582.38l-.698%201.067l-.312.387l-.54-.436l.29-.359zm-39.228.154l.377.584l-1.46.942l-.377-.585zm-121.224-.774l.949%201.455l-.582.38l-.95-1.456zm38.72.142l.49.4l.895.584l-.38.582l-.923-.604l-.52-.421zm84.19-.675l.438.54l-1.35%201.092l-.438-.54zm38.73-.667l.581.38l-.949%201.455l-.582-.38zm-124.61-.025l1.35%201.093l-.437.54l-1.35-1.093zm-38.217-.596l.949%201.455l-.582.38l-.95-1.455zm125.787-.08l.437.54l-1.35%201.093l-.437-.54zm-89.26-.691l1.35%201.093l-.437.54l-1.35-1.093zm127.487-.429l.582.38l-.95%201.455l-.581-.38zm-36.537-.247l.437.54l-1.35%201.093l-.438-.54zm-128.665-.373l.95%201.455l-.583.38l-.949-1.456zm36.025-.318l1.35%201.093l-.436.54l-1.35-1.093zm94.238-.723l.492.492l-.67.667l-.644.52l-.437-.54l.616-.496zm36.126-.159l.582.38l-.95%201.455l-.581-.38zm-167.576-.62l.949%201.454l-.582.38L43.47%20179zm35.691.002l1.228%201.229l-.49.491l-1.23-1.228zm97.296-.76l.492.492l-1.229%201.228l-.491-.491zm35.776-.443l.582.38l-.949%201.455l-.582-.38zm-134.609-.334l1.229%201.229l-.492.491l-1.228-1.228zm-35.341-.286l.949%201.455l-.582.38l-.95-1.456zm135.711-.473l.491.491l-1.228%201.228l-.491-.491zm35.242-.79l.62.314l-.788%201.549l-.62-.315zm-137.149.013l1.229%201.228l-.492.491l-1.228-1.228zm-34.742-.672l.787%201.549l-.62.315l-.787-1.549zm138.186-.088l.491.491l-1.228%201.228l-.491-.49zm-104.863-.834l.722.897l.389.388l-.491.491l-.413-.415l-.747-.923zm139.552-.357l.62.315l-.787%201.548l-.62-.314zm-33.353-.478l.54.437l-1.093%201.35l-.54-.436zm-140.507-.18l.787%201.548l-.62.315l-.786-1.548zm32.94-.674l1.093%201.35l-.54.437l-1.093-1.35zm141.905-.606l.62.315l-.787%201.549l-.62-.315zm-32.971-.23l.54.438l-1.093%201.35l-.54-.437zm-142.858-.428l.787%201.549l-.62.315l-.787-1.55zm32.557-.426l1.093%201.35l-.54.438l-1.093-1.35zm144.257-.853l.62.315l-.788%201.548l-.62-.315zm-32.589.018l.54.437l-1.092%201.35l-.54-.437zm-145.21-.676l.787%201.548l-.62.315l-.787-1.549zm32.225-.17l.19.29l.853%201.052l-.54.437l-.895-1.11l-.19-.29zm59.265.896l.07.691l-1.104.11l-.673-.021l.022-.695l.347.011l.28.012zm-3.857.015l1.736.056l-.022.695l-1.737-.056zm-2.173-.07l1.736.056l-.022.695l-1.736-.056zm8.192-.167l.07.691l-1.728.178l-.07-.692zm-10.296-.083l1.255.224l.413.013l-.022.694l-.347-.01l-.115-.008l-1.304-.229zm12.458-.139l.07.692l-1.727.177l-.071-.691zm-14.599-.236l1.711.3l-.12.684l-1.71-.3zm16.67-.214l.169.675l-1.685.42l-.169-.673zm48.554-.903l.581.38l-.949%201.455l-.582-.38zm-67.365.741l1.711.3l-.12.685l-1.71-.3zm99.71-.95l.619.315l-.787%201.549l-.62-.315zm-78.79.585l.169.674l-1.686.422l-.168-.674zm-22.95-.258l1.654.53l-.212.661l-1.654-.53zm-77.93-.989l.297.783l.391.77l-.62.314l-.405-.803l-.312-.816zm102.989.72l.168.674l-1.685.422l-.169-.674zm-71.065-.77l.949%201.456l-.582.38l-.95-1.455zm43.935.377l1.655.53l-.212.66l-1.654-.529zm29.083-.441l.266.642l-1.606.664l-.265-.642zm43.57-.835l.582.38l-.95%201.455l-.581-.38zm-74.65.578l.31.156l1.272.409l-.212.662l-1.337-.433l-.345-.172zm106.553-.971l.649.248l-.621%201.623l-.65-.249zm-73.465.397l.266.642l-1.605.664l-.266-.642zm-35.033-.397l1.554.776l-.31.622l-1.555-.777zm-41.181-.527l.95%201.455l-.583.38l-.949-1.456zm-31.514-.16l.621%201.622l-.648.248l-.622-1.622zm109.654.186l.345.602l-.3.173l-.395.223l-.907.375l-.266-.642l.867-.356zm-38.903-.471l1.554.776l-.31.622l-1.555-.777zm79.727-.455l.582.38l-.95%201.454l-.581-.38zm-38.939-.156l.346.603l-1.507.864l-.346-.603zm70.43-.447l.65.249l-.621%201.622l-.65-.248zm-151.643-.318l.95%201.455l-.582.38l-.95-1.455zm38.588.311l.288.195l.516.353l.643.321l-.31.622l-.311-.155l-.372-.19l-.843-.57zm-69.69-.68l.62%201.622l-.648.248l-.622-1.622zm114.2.053l.346.603l-1.507.864l-.345-.603zm38.173-.583l.617.32l-.285.547l-.63.967l-.583-.38l.614-.937zm-84.483-.008l1.439.974l-.39.575l-1.438-.974zm115.633-.805l.649.249l-.621%201.622l-.65-.248zm-67.587.18l.427.547l-1.127.876l-.311.179l-.346-.603l.287-.165zm-85.857-.343l.798%201.543l-.618.32l-.798-1.544zm-30.857-.524l.621%201.622l-.649.248l-.62-1.622zm66.868.273l1.439.974l-.39.576l-1.438-.974zm87.282-.703l.617.319l-.798%201.543l-.617-.32zm-35.723-.04l.428.547l-1.37%201.069l-.427-.548zm-53.178-.625l1.288%201.165l-.467.516l-1.288-1.166zm119.829-.247l.649.248l-.621%201.622l-.65-.248zm-155.22-.064l.798%201.543l-.617.319l-.798-1.543zm-30.635-.624l.621%201.622l-.649.249l-.62-1.623zm120.918.222l.427.548l-1.37%201.069l-.427-.548zm35.007-.553l.617.32l-.798%201.542l-.617-.319zm-91.51-.193l1.287%201.166l-.466.515l-1.288-1.166zm-34.778-.783l.798%201.543l-.618.32l-.798-1.544zm156.909-.024l.671.178l-.198.745l-.36.937l-.648-.249l.347-.901zm-64.135.042l.498.485l-1.211%201.244l-.498-.484zm-123.03-.753l.443%201.68l-.671.177l-.444-1.68zm63.422.06l1.288%201.165l-.466.515l-1.288-1.165zm94.12-.28l.618.32l-.798%201.543l-.617-.32zm-32.996-.585l.498.485l-1.211%201.245l-.498-.485zm-95.188-.393l.282.742l.415.804l-.617.319l-.431-.839l-.298-.778zm158.362-.192l.671.177l-.443%201.68l-.672-.178zm-125.646-.194l1.112%201.334l-.534.445l-1.112-1.334zm-62.63-.517l.444%201.68l-.671.177l-.444-1.68zm158.886-.1l.65.248l-.621%201.622l-.65-.248zm-32.35-.164l.563.408l-.203.281l-.09.118l-.901.926l-.498-.485l.869-.887zm-97.399-.863l.621%201.623l-.649.248l-.62-1.623zm32.102-.026l1.112%201.335l-.534.444l-1.112-1.334zm127.592-.238l.672.178l-.444%201.68l-.672-.178zm-61.02-.633l.564.408l-1.02%201.406l-.562-.407zM33.25%20152.76l.443%201.68l-.672.177l-.443-1.68zm160.217-.03l.649.249l-.62%201.622l-.65-.248zm-99.706-.712l.184.294l.18.295l.638.766l-.533.445l-.667-.805l-.391-.628zm-31.596-.314l.62%201.623l-.648.248l-.621-1.623zm161.025-.335l.672.178l-.444%201.68l-.672-.178zm-60.3-.292l.564.407l-1.02%201.407l-.562-.407zm31.353-.377l.65.249l-.621%201.622l-.65-.248zm-161.548-.042l.443%201.68l-.672.177l-.443-1.68zm59.915-.484l.92%201.473l-.59.368l-.92-1.473zm-31.222-.5l.621%201.623l-.649.248l-.62-1.623zm102.625-.395l.614.325l-.524.984l-.393.543l-.563-.407l.204-.282l.163-.22zm59.732-.011l.672.177l-.444%201.68l-.672-.178zm-28.845-.597l.672.177l-.28%201.059l-.244.634l-.649-.248l.232-.599zm-162.76-.114l.443%201.68l-.672.177l-.443-1.68zm59.32-.227l.92%201.474l-.59.367l-.92-1.473zm-30.615-.722l.442%201.68l-.672.177l-.442-1.68zm104.184-.25l.615.325l-.813%201.535l-.614-.325zm59.137-.184l.686.109l-.21%201.31l-.114.43l-.672-.177l.107-.397zm-28.713-.605l.672.177l-.442%201.68l-.672-.177zm-104.957-.129l.535%201.203l.198.317l-.59.368l-.184-.295l-.036-.065l-.557-1.244zm-58.71.009l.274%201.715l-.686.11l-.274-1.716zm28.506-.942l.442%201.68l-.672.176l-.442-1.68zm105.754-.07l.614.325l-.812%201.535l-.615-.325zm58.462-.41l.686.11l-.273%201.715l-.686-.11zm-134.9-.57l.71%201.585l-.634.284l-.71-1.586zm106.398.01l.672.177l-.442%201.68l-.672-.177zm-164.561-.165l.273%201.716l-.686.109l-.273-1.716zm135.387-.838l.653.24l-.6%201.63l-.651-.24zm-107.093-.06l.442%201.68l-.672.177l-.442-1.68zm165.11-.523l.687.11l-.273%201.715l-.686-.11zm-136.128-.408l.71%201.585l-.635.284l-.71-1.586zm107.838-.107l.672.176l-.442%201.68l-.672-.177zm-165.456-.21l.273%201.715l-.686.11l-.273-1.716zm136.479-.732l.652.24l-.599%201.63l-.652-.24zm-108.26-.113l.191%201.236l.115.436l-.672.177l-.089-.336l-.033-.135l-.198-1.272zm165.87-.576l.686.109l-.273%201.715l-.687-.109zm-96.695.945l.038.694l-1.734.096l-.039-.694zm2.17-.12l.038.693l-1.734.096l-.039-.693zm-5.953-.243l1.707.323l-.129.683l-1.707-.323zm-36.6-.879l.479%201.67l-.668.192l-.479-1.67zm108.753-.189l.686.107l-.267%201.716l-.686-.107zm-64.22.617l.206.663l-1.659.515l-.206-.663zm-9.887-.21l.313.15l.64.322l.573.108l-.13.683l-.34-.064l-.318-.072l-1.04-.502zm-91.999-.647l.273%201.716l-.686.11l-.273-1.716zm103.769-.014l.358.595l-.297.18l-.796.467l-.525.163l-.206-.663l.332-.103l.117-.026zm33.801-.611l.653.24l-.6%201.63l-.652-.24zm-47.53.328l1.566.754l-.302.626l-1.565-.754zm-61.812-.549l.267%201.717l-.687.106l-.267-1.716zm166.544-.575l.687.11l-.274%201.715l-.686-.11zm-89.142.285l.359.595l-1.488.897l-.358-.595zm-48.876-.524l.479%201.67l-.668.191l-.479-1.67zm31.653.061l1.347%201.097l-.44.539l-1.346-1.097zm78.033-.309l.686.107l-.267%201.717l-.686-.107zm-166.736-.205l.018.347l-.001.012l.21%201.324l-.686.109l-.214-1.36l-.02-.397zm138.288-.597l.68.147l-.367%201.698l-.679-.147zm-30.881.102l.49.491l-1.227%201.228l-.492-.491zm-79.217-.386l.267%201.717l-.687.107l-.266-1.717zm59.027-.053l.209.277l.222.313l.716.583l-.439.538l-.269-.219l-.505-.424l-.49-.65zm107.99-.504l.694.035l-.089%201.735l-.693-.035zm-138.683-.165l.05.344l.006.073l.35%201.22l-.668.191l-.36-1.267l-.065-.463zm110.545-.34l.687.107l-.267%201.717l-.686-.107zm-58.345-.154l.595.359l-.18.297l-.325.52l-.608.608l-.49-.49l.245-.247l.31-.295zm-108.835-.074l.09%201.735l-.695.035l-.089-1.735zm86.02-.499l1.045%201.387l-.555.419l-1.045-1.388zm52.837-.051l.68.146l-.367%201.698l-.679-.146zm-110.839-.276l.018.346l.002.078l.196%201.261l-.686.107l-.2-1.297l-.024-.46zm167.411-.612l.694.036l-.089%201.735l-.694-.036zm-139.099-.146l.244%201.72l-.688.098l-.244-1.72zm53.627-.204l.595.359l-.897%201.488l-.595-.359zm57.396-.112l.694.036l-.089%201.735l-.694-.036zm-167.463-.27l.088%201.734l-.694.036l-.088-1.735zm85.222-.2l.684%201.597l-.639.273l-.684-1.596zm54.079-.27l.693.044l-.022.347l-.036.506l-.197.913l-.68-.147l.074-.34l.116-.521zm-111.284-.357l.089%201.735l-.694.035l-.09-1.734zm167.633-.611l.694.035l-.089%201.735l-.694-.036zm-84.891-.142l.663.206l-.514%201.659l-.664-.206zm-54.624.014l.244%201.72l-.688.098l-.244-1.72zm111.44-.334l.694.035l-.09%201.735l-.693-.035zm-83.075-.246l.053.343l-.007.027l.504%201.175l-.639.274l-.137-.32l-.39-.94l-.07-.452zm-84.611-.025l.088%201.735l-.694.035l-.088-1.735zm139.55-.468l.694.044l-.111%201.734l-.694-.045zm-111.533-.359l.089%201.735l-.694.036l-.09-1.735zm83.371-.61l.692.065l-.032.346l-.032.269l-.353%201.137l-.664-.206l.103-.332l.236-.734zm84.484-.001l.694.035l-.089%201.735l-.694-.035zm-139.774-.07l-.003%201.05l.09.632l-.689.097l-.048-.344l-.045-.336v-1.1zm111.699-.392l.694.036l-.089%201.735l-.694-.036zm-83.52-.223l.267%201.717l-.687.107l-.267-1.717zm-84.388-.048l.088%201.735l-.694.035l-.088-1.734zm139.8-.466l.694.044l-.111%201.734l-.693-.045zm-111.784-.36l.09%201.735l-.695.035l-.089-1.735zm84.234-1.803l.14%201.263v.002l.052.461l-.096.01l-.115%201.257l-.692-.064l.153-1.66l-.133-1.192zm84.492.014l.088%201.735l-.07.004l-.06%201.209l-.695-.036l.089-1.735h.012l-.058-1.142zM86.23%20127.702v1.737h-.695v-1.737zm112.397-1.104l.056%201.112l.033.002l-.017.31l.017.31l-.033.003l-.038.75l-.694-.036l.052-1.026l-.07-1.39zm-84.908.527l.693.062l-.031.346l-.094.944l.055.353l-.687.107l-.053-.343l-.005-.095zm-84.407-.082l.694.035l-.048.908l.04.791l-.693.036l-.04-.827zm112.408.74l-.007.07l.06.534l.594-.066l.044-.472v-.002zm28.753-1.189l.111%201.734l-.693.044l-.112-1.733zm27.549%201.082l-.019.347l.019.345l.661-.033l.016-.312l-.016-.313zm28.105.1l.03.592l.624-.031l.028-.526zm-168.71-1.56l.694.036l-.089%201.735l-.694-.036zm28.813-.687v1.737h-.695v-1.737zm27.682-.568l.692.061l-.154%201.73l-.692-.061zm-84.489-.09l.694.036l-.089%201.735l-.693-.035zm112.608-.447l.192%201.726l-.69.077l-.193-1.726zm28.303.001l.11%201.734l-.692.044l-.112-1.733zm28.181.002l.09%201.735l-.695.036l-.089-1.735zm28.137%200l.089%201.735l-.694.036l-.09-1.735zm-169.123-.381l.694.035l-.09%201.735l-.693-.036zm28.25-.723l.689.098l-.244%201.72l-.688-.098zm28.904-.49l.656.229l-.572%201.64l-.656-.23zm-85.149-.132l.694.036l-.089%201.735l-.694-.036zm111.65-.381l.628%201.62l-.648.25l-.628-1.618zm29.01-.064l.112%201.734l-.694.045l-.11-1.734zm28.21%200l.089%201.736l-.694.035l-.089-1.735zm28.137%200l.089%201.736l-.694.035l-.089-1.735zm-168.901-.381l.694.036l-.089%201.734l-.694-.035zm28.445-.703l.688.097l-.244%201.72l-.688-.098zm29.588-.351l.58.382l-.19.29l-.362.531l-.218.626l-.656-.23l.114-.327l.141-.374zm-86.028-.29l.694.035l-.089%201.735l-.694-.035zm110.49-.19l.198.285l.453.67l.24.617l-.648.252l-.126-.324l-.076-.222l-.612-.883zm29.615-.263l.367%201.698l-.68.147l-.366-1.699zm28.481-.021l.09.594l.06%201.17l-.693.036l-.057-1.135l-.086-.559zm28.2.03l.088%201.734l-.694.035l-.089-1.734zm-168.575-.408l.686.107l-.147.938l-.039.75l-.694-.035l.042-.786zm59.012-.674l.58.382l-.954%201.451l-.58-.382zm-30.477.015l.687.097l-.244%201.72l-.688-.097zm52.506-.466l.99%201.428l-.571.396l-.99-1.428zm-109.141-.194l.694.036l-.089%201.734l-.694-.035zm139.536-.407l.367%201.698l-.68.147l-.366-1.698zm28.605-.044l.267%201.716l-.686.107l-.267-1.716zm28.422.006l.089%201.735l-.694.036l-.089-1.735zm-168.13-.383l.687.106l-.267%201.717l-.686-.107zm60.296-.094l.472.51l-1.275%201.18l-.472-.51zm-31.462-.55l.668.192l-.479%201.67l-.668-.192zm50.2.154l1.318%201.13l-.452.528l-1.319-1.13zm-107.194-.873l.686.11l-.273%201.715l-.686-.11zm138.726-.368l.12.326l.062.18l.263%201.22l-.679.146l-.25-1.173l-.168-.46zm-48.5.257l.334.61l-.304.166l-.275.14l-.732.678l-.472-.51l.255-.236l.545-.491zm77.309-.297l.266%201.717l-.686.106l-.267-1.716zm28.435-.031l.273%201.715l-.686.11l-.274-1.716zm-90.591-.008l.31.155l.38.202l.793.68l-.452.527l-.264-.226l-.458-.406l-.62-.31zm-76.884-.338l.686.107l-.267%201.716l-.686-.107zm29.098-.585l.668.192l-.48%201.67l-.667-.192zm34.537.212l.335.609l-1.522.837l-.335-.61zm11.305-.261l1.553.777l-.31.621l-1.554-.776zm-103.093-.727l.686.11l-.273%201.715l-.686-.11zm137.634-.262l.6%201.63l-.653.24l-.599-1.63zm29.225-.147l.267%201.716l-.687.107l-.267-1.717zm-72.945.68l.183.67l-1.676.458l-.182-.67zm101.372-.71l.273%201.715l-.686.109l-.273-1.716zm-94.354.552l1.695.376l-.15.679l-1.696-.377zm-72.446-.9l.687.107l-.267%201.717l-.686-.107zm67.623.57l.015.694l-.347.008l-1.259.342l-.183-.67l.336-.092l1.043-.274zm2.956-.067l.118.008l1.323.294l-.151.678l-.34-.075l-.9-.21l-.382.008l-.015-.695zm-41.09-1.035l.635.283l-.142.318l-.177.388l-.252.878l-.668-.191l.269-.925zm40.307%201.053l.015.695l-1.737.038l-.015-.694zm-97.94-1.88l.686.109l-.273%201.715l-.686-.11zm136.543-.156l.599%201.63l-.652.24l-.6-1.63zm29.44-.25l.442%201.68l-.672.177l-.442-1.68zm28.619-.034l.273%201.715l-.686.11l-.273-1.716zm-165.881-.334l.672.177l-.442%201.68l-.672-.177zm29.8-.383l.635.284l-.71%201.585l-.634-.284zm-58.18-.99l.687.11l-.273%201.715l-.687-.11zm135.296-.03l.543%201.031l.213.58l-.653.24l-.12-.326l-.074-.211l-.523-.99zm29.792-.33l.443%201.68l-.672.176l-.443-1.68zm28.831-.08l.273%201.716l-.686.11l-.273-1.716zM59.987%20109l.672.178l-.442%201.68l-.672-.177zm30.136-.264l.634.284l-.71%201.585l-.634-.283zm75.21-.958l.813%201.536l-.614.325l-.812-1.536zm-133.937-.194l.687.109l-.274%201.715l-.686-.109zm164.193-.317l.442%201.68l-.672.177l-.442-1.68zm29.042-.123l.273%201.716l-.686.109l-.273-1.716zm-164.09-.245l.671.177l-.442%201.68l-.672-.177zm30.667-.095l.59.367l-.92%201.474l-.59-.368zm73.11-.947l.812%201.536l-.614.324l-.813-1.535zm-132.369-.41l.672.177l-.444%201.68l-.672-.178zm162.969-.283l.384%201.01l.176.671l-.672.177l-.165-.636l-.372-.973zm29.117-.148l.444%201.68l-.672.177l-.444-1.68zm-131.676-.056l.59.368l-.92%201.473l-.59-.368zm-31.104-.15l.649.248l-.62%201.622l-.65-.248zm101.81-.785l1.02%201.407l-.563.408l-1.02-1.407zm-130.56-.68l.671.177l-.444%201.68l-.671-.178zm161.636-.21l.62%201.622l-.648.248l-.62-1.622zm-100.631-.02l.59.369l-.92%201.473l-.59-.367zm129.97-.2l.444%201.679l-.672.177l-.444-1.68zm-161.45-.135l.65.248l-.621%201.622l-.65-.248zm99.76-.515l1.018%201.407l-.563.408l-1.019-1.407zm-66.873-.865l.534.445l-1.112%201.334l-.534-.445zm-61.859-.157l.672.178l-.444%201.68l-.671-.178zm160.306-.139l.62%201.623l-.649.248l-.62-1.622zm29.56-.291l.443%201.68l-.671.177l-.444-1.68zm-160.117-.063l.649.248l-.62%201.623l-.65-.249zm97.707-.245l1.02%201.407l-.564.408l-1.019-1.407zM96.31%2099.73l.534.445l-1.112%201.334l-.534-.444zm-62.695-.588l.672.178l-.443%201.68l-.672-.178zm158.974-.068l.62%201.623l-.648.248l-.62-1.622zm-33.645-.145l1.211%201.245l-.497.485l-1.212-1.245zm-95.28-.217l.617.32l-.16.308l-.105.2l-.402%201.05l-.65-.248l.418-1.085zm158.707%200l.443%201.68l-.671.177l-.444-1.68zm-124.58-.634l.466.515l-.258.234l-.113.097l-.763.916l-.533-.445l.796-.95zm59.637-.706l1.211%201.245l-.497.484l-1.212-1.244zm34.127-.255l.798%201.543l-.617.32l-.798-1.544zM34.228%2097.02l.649.249l-.153.393l-.326%201.236l-.672-.178l.338-1.271zm30.434-.238l.617.32l-.798%201.542l-.618-.32zm157.049-.177l.335.88l.212.805l-.672.177l-.2-.77l-.324-.844zM99.4%2096.62l.466.515L98.58%2098.3l-.466-.516zm56.402-.756l.668.526l.651.67l-.498.484l-.615-.637l-.634-.495zm34.752-.677l.798%201.543l-.617.319l-.798-1.543zm-155.55-.196l.649.248l-.621%201.622l-.65-.248zm66.007.17l.467.515l-1.288%201.166l-.467-.515zm-35.352-.31l.617.32l-.798%201.543l-.617-.32zm155.274-.276l.62%201.622l-.648.249l-.621-1.623zm-66.845-.048l1.37%201.069l-.428.548l-1.37-1.07zm-51.325-.724l.39.575l-.939.632l-.413.373l-.466-.515l.257-.233l.194-.17zm86.793-.547l.798%201.543l-.617.32l-.798-1.544zm-153.775-.295l.649.248l-.621%201.622l-.65-.248zm116.594.229l1.37%201.069l-.428.548l-1.37-1.07zm-85.717-.27l.617.32l-.798%201.543l-.618-.32zm153.498-.375l.62%201.622l-.648.249l-.621-1.623zm-115.593.04l.39.575l-1.439.974l-.39-.576zm45.942-.588l1.507.864l-.345.603l-1.507-.865zm37.903-.625l.949%201.455l-.582.38l-.95-1.455zm-82.045-.006l.39.576l-1.439.973l-.39-.575zm-38.52-.308l.581.38l-.949%201.455l-.582-.38zm-31.285-.127l.649.248l-.621%201.623l-.65-.249zm182.82-.416l.622%201.623l-.65.248l-.62-1.622zm-70.758.4l1.507.864l-.346.603l-1.507-.864zm-40.299-.587l.311.622l-1.554.777l-.31-.622zm78.899-.776l.95%201.455l-.583.38l-.949-1.455zm-40.485.282l1.507.864l-.346.603l-1.507-.864zm-77.705-.596l.582.38l-.95%201.455l-.581-.38zm-31.695-.337l.649.249l-.621%201.622l-.65-.249zm72.93.455l.311.622l-1.554.777l-.31-.622zm108.337-.87l.62%201.622l-.648.248l-.621-1.622zm-73.91.486l1.605.664l-.266.643l-1.605-.665zm-32.483-.588l.311.622l-1.554.777l-.31-.622zm73.823-.652l.95%201.455l-.582.38l-.95-1.455zm-43.349.41l1.606.663l-.266.642l-1.605-.664zm-72.465-.724l.582.38l-.95%201.454l-.582-.38zm44.126.32l.211.662l-1.654.53l-.212-.663zm-76.12-.857l.62.315l-.446.872l-.258.674l-.65-.248l.274-.708zm102.378.486l.338.084l.218.059l1.122.464l-.265.642l-1.074-.448l-.507-.127zm77.068-.883l.787%201.549l-.619.315l-.787-1.549zm-101.256.592l.211.661l-1.654.53l-.212-.662zm22.08-.236l1.685.421l-.168.675l-1.686-.422zm46.274-.917l.444.552l.582.892l-.582.38l-.56-.864l-.424-.523zm-66.21.591l.12.685l-.343.06l-.45.075l-.844.27l-.212-.661l.89-.282zm-47.042-.88l.54.438l-.666.82l-.352.54l-.582-.38l.373-.568zm64.87.679l1.685.421l-.169.674l-1.685-.42zm-15.688-.174l.12.684l-1.711.3l-.12-.684zm13.502-.2l1.192.126l.57.142l-.168.674l-.337-.084l-.185-.05l-1.143-.117zm-94.992-.995l.62.314l-.787%201.55l-.62-.316zm83.63.82l.12.684l-1.71.3l-.12-.684zm9.2-.047l1.728.177l-.071.691l-1.728-.177zm84.648-1.17l.787%201.548l-.62.315l-.787-1.548zm-86.81.948l1.728.177l-.071.692l-1.728-.178zm-4.826.098l.022.694l-1.736.056l-.022-.694zm2.172-.07l.023.695l-1.737.055l-.022-.694zm2.173-.07l.022.695l-1.736.056l-.022-.695zm54.006-1.22l1.093%201.351l-.54.437l-1.093-1.35zm-110.517-.288l.54.437l-1.093%201.35l-.54-.437zm-32.691-.939l.62.315l-.788%201.549l-.619-.315zm175.508-.397l.787%201.549l-.62.315l-.786-1.549zm-33.667-.065l1.093%201.35l-.54.438l-1.093-1.35zm-107.783-.288l.54.437l-1.093%201.35l-.54-.437zm-33.073-1.188l.62.315l-.788%201.549l-.62-.315zm139.489-.213l1.092%201.35l-.54.437l-1.092-1.35zm34.05-.183l.786%201.548l-.619.315l-.787-1.549zm-139.099-.106l.54.437l-1.093%201.35l-.54-.437zm103.5-1.287l1.228%201.229l-.49.491l-1.23-1.228zm-136.956-.148l.62.315l-.787%201.548l-.62-.314zm35.037-.11l.492.49l-1.229%201.229l-.491-.492zm136.533-.287l.787%201.549l-.62.314l-.787-1.548zm-36.15-.991l1.228%201.228l-.492.491l-1.228-1.228zm-98.846-.26l.492.492L78%2079.203l-.491-.491zm-35.422-.237l.582.38l-.95%201.455l-.581-.38zm169.225-.372l.949%201.455l-.582.38l-.95-1.456zm-36.495-.668l1.229%201.228l-.492.491l-1.228-1.228zm-95.77-.26l.49.492l-1.228%201.228l-.491-.491zm-35.773-.52l.582.38l-.949%201.455l-.582-.38zm166.85-.373l.95%201.455l-.582.38l-.95-1.455zm-36.95-.318l.949.776l.386.386l-.491.492l-.36-.363l-.923-.753zm-92.466-.239l.44.538l-1.343%201.101l-.44-.537zm-36.247-.89l.582.379l-.949%201.455l-.582-.38zm164.476-.373l.95%201.455l-.583.38l-.949-1.456zm-37.447.128l1.346%201.098l-.44.538l-1.346-1.098zm-89.102-.243l.441.538l-1.343%201.101l-.44-.537zm87.418-1.131l1.346%201.098l-.44.538l-1.346-1.098zm-124.157-.202l.582.38l-.95%201.455l-.581-.38zm38.42-.045l.44.537l-1.343%201.102l-.44-.537zm123.681-.328l.949%201.455l-.582.38l-.949-1.455zm-39.629-.8l1.346%201.099l-.439.538l-1.346-1.098zm-82.29-.206l.376.584l-.292.188l-.288.183l-.78.64l-.44-.537l.812-.664zm-38.995-.442l.582.38l-.95%201.455l-.581-.38zm159.673-.377l.219.27l.052.068l.732%201.122l-.582.38l-.711-1.094l-.25-.31zm-40.258-.155l1.454.95l-.38.581l-1.454-.949zm-78.593-.204l.376.584l-1.46.942l-.376-.584zm-39.44-.986l.54.437l-1.09%201.351l-.541-.436zm116.212.002l1.455.95l-.38.582l-1.454-.95zm40.714-.348l1.091%201.351l-.54.437l-1.092-1.352zm-115.66.155l.377.584l-1.46.941l-.377-.584zm73.126-.994l1.455.949l-.38.582l-1.455-.95zm-71.299-.184l.377.584l-1.46.941l-.377-.584zm-41.727-.322l.54.437l-1.091%201.351l-.54-.436zm154.195-.346l1.09%201.351l-.54.437l-1.091-1.352zm-43.104-.209l1.543.798l-.319.617l-1.543-.798zm-67.413-.153l.319.618l-1.543.798l-.32-.618zm-42.313-.983l.54.437l-1.09%201.351l-.541-.436zm107.796.138l1.543.798l-.32.617l-1.542-.798zm43.668-.484l1.091%201.351l-.54.437l-1.092-1.352zm-107.22.33l.318.618l-1.542.798l-.32-.617zM158.041%2064l1.543.798l-.319.617l-1.543-.798zm-59.691-.153l.319.617l-1.543.799l-.32-.618zm-44.809-.677l.541.437l-1.091%201.351l-.54-.436zm148.734-.346l1.091%201.351l-.54.437l-1.092-1.351zm-46.237.245l.794.306l.822.425l-.32.617l-.785-.41l-.76-.29zm-55.67-.12l.248.65l-1.033.393l-.527.272l-.319-.617l.562-.288zm53.64-.657l1.623.62l-.249.65l-1.622-.62zm-51.61-.119l.248.65l-1.622.62l-.248-.65zm-47.425-.684l.491.491l-.246.246l-.098.096l-.764.945l-.54-.436l.788-.973zm145.835-.315l.709.711l.483.6l-.54.436l-.46-.572l-.683-.683zm-48.83.342l1.623.62l-.249.65l-1.622-.621zm-47.55-.12l.248.65l-1.622.62l-.248-.649zm45.52-.657l1.623.62l-.249.65l-1.622-.62zm-43.49-.119l.248.65l-1.622.62l-.248-.65zm-49.948-.668l.49.491l-1.227%201.229l-.492-.492zm142.761-.315l1.229%201.229l-.492.491l-1.228-1.228zm-51.46.534l1.68.442l-.176.672l-1.68-.442zm-39.206-.085l.177.672l-1.68.442l-.177-.672zm37.105-.469l1.68.443l-.177.672l-1.68-.443zm-35.003-.084l.177.672l-1.68.442l-.177-.672zm32.901-.469l1.68.442l-.177.672l-1.68-.442zm-85.562-.649l.492.492l-1.229%201.228l-.49-.491zm54.763.565l.177.672l-1.68.442l-.177-.672zm84.926-.88l1.228%201.229l-.491.491l-1.229-1.228zm-56.29.532l1.286.202l.455.12l-.177.671l-.42-.112l-1.251-.195zm-26.465-.051l.107.686l-1.717.267l-.107-.687zm24.317-.283l1.716.267l-.106.686l-1.717-.267zm-22.17-.051l.107.686l-1.716.267l-.107-.686zm20.022-.283l1.717.267l-.107.686l-1.717-.266zm-17.874-.051l.107.687l-1.717.266l-.106-.686zm-59.692-1.035l.492.492l-1.229%201.228l-.491-.491zm75.378.794l.475.026l1.282.199l-.107.687l-1.246-.196l-.44-.022zm-13.495-.017l.036.693l-.736.036l-.953.149l-.107-.687l.99-.152zm11.325-.095l1.735.09l-.036.693l-1.735-.089zm-9.154-.017l.036.694l-1.735.09l-.036-.695zm72.56-.98l1.23%201.229l-.492.491l-1.229-1.228zm-65.577.886l1.735.089l-.036.694l-1.734-.09zm-4.812-.017l.035.694l-1.735.089l-.035-.694zm2.642-.094l1.734.089l-.035.694l-1.735-.09zm-.472-.017l.036.694l-1.735.089l-.036-.694zm-66.858-1.98l.491.492l-1.228%201.228l-.491-.491zm133.54-.314l1.23%201.228l-.492.491l-1.228-1.228zm-131.9-1.163l.437.541l-.805.647l-.472.472l-.491-.491l.5-.497zm130.23-.28l1.35%201.092l-.436.54l-1.351-1.09zM64.451%2052.499l.437.54l-1.352%201.092l-.436-.54zm126.847-.28l1.352%201.092l-.437.54l-1.351-1.091zM66.143%2051.132l.437.541l-1.352%201.091l-.436-.54zm123.465-.28l1.352%201.092l-.437.54l-1.351-1.09zM67.834%2049.768l.437.54l-1.352%201.092l-.436-.54zm120.083-.28l1.352%201.092l-.437.54l-1.351-1.091zM69.525%2048.401l.437.541l-1.352%201.091l-.437-.54zm116.701-.28l1.352%201.092l-.437.54l-1.351-1.09zM71.342%2047.15l.38.582l-1.455.949l-.38-.582zm113.04-.244l1.456.95l-.38.581l-1.455-.949zm-111.22-.944l.38.582l-1.455.95l-.38-.583zm109.4-.243l1.455.95l-.38.581l-1.454-.949zm-107.579-.944l.38.582l-1.455.949l-.38-.582zm105.759-.243l1.455.949l-.38.582l-1.455-.95zm-103.938-.944l.38.582l-1.456.949l-.38-.582zm102.117-.243l1.455.949l-.38.582l-1.454-.95zM78.624%2042.4l.38.583l-1.455.948l-.38-.582zm98.42-.22l.31.158l.122.064l1.08.704l-.38.582l-1.047-.685l-.4-.203zm-96.45-.783l.315.62l-1.549.787l-.314-.62zm94.513-.201l1.548.787l-.314.62l-1.55-.788zm-92.575-.783l.315.62l-1.55.786l-.314-.62zm90.637-.202l1.549.787l-.315.62l-1.549-.788zm-88.7-.783l.315.62l-1.548.787l-.315-.62zm86.763-.202l1.548.787l-.315.62l-1.548-.787zm-84.825-.783l.315.62l-1.549.787l-.315-.62zm82.887-.201l1.549.787l-.315.62l-1.549-.788zm-80.892-.743l.249.649l-.504.19l-1.036.527l-.315-.62l1.069-.54zm78.878-.16l.986.38l.639.325l-.315.62l-.606-.31l-.953-.365zm-76.848-.617l.248.649l-1.622.62l-.248-.648zm74.818-.16l1.622.622l-.248.649l-1.622-.621zm-72.788-.617l.248.649l-1.622.62l-.249-.648zm70.758-.16l1.623.622l-.249.649l-1.622-.621zm-68.729-.617l.249.649l-1.622.62l-.249-.648zm66.7-.16l1.622.622l-.249.649l-1.622-.621zm-64.67-.617l.249.649l-1.623.62l-.248-.648zm62.64-.16l1.622.622l-.248.649l-1.623-.621zm-60.537-.513l.177.672l-1.058.277l-.566.217l-.248-.65l.6-.227zm58.42-.114l1.68.444l-.178.672l-1.68-.444zm-56.319-.441l.178.672l-1.68.443l-.177-.672zm54.217-.114l1.68.444l-.178.672l-1.68-.444zm-52.115-.441l.177.672l-1.68.443l-.177-.672zm50.014-.114l1.68.444l-.178.671l-1.68-.443zm-47.913-.441l.177.671l-1.68.444l-.177-.672zm45.811-.114l1.68.444l-.177.671l-1.68-.443zm-43.71-.441l.178.671l-1.68.444l-.177-.672zm41.61-.114l1.679.444l-.178.671l-1.68-.443zm-39.44-.283l.11.686l-1.716.273l-.109-.686zm37.26-.07l1.715.273l-.11.686l-1.715-.273zm-35.113-.272l.11.686l-1.716.274l-.11-.687zm32.966-.07l1.716.273l-.11.687l-1.715-.274zm-30.82-.272l.11.687l-1.716.273l-.109-.686zm28.674-.07l1.715.274l-.11.686l-1.715-.273zm-26.527-.271l.11.686l-1.716.273l-.11-.686zm24.38-.07l1.716.273l-.11.686l-1.715-.273zm-22.234-.272l.11.686l-1.716.273l-.11-.686zm20.045-.016l.58.031l1.178.188l-.109.686l-1.141-.184l-.544-.027zm-17.836-.089l.035.694l-1.735.089l-.035-.694zm15.665-.022l1.735.088l-.035.694l-1.735-.088zm-13.495-.089l.036.694l-1.735.09l-.035-.695zm11.325-.022l1.735.088l-.036.694l-1.735-.088zm-9.154-.088l.036.694l-1.735.088l-.036-.694zm6.983-.023l1.735.088l-.035.694l-1.735-.088zm-4.812-.088l.035.694l-1.735.088l-.035-.694zm2.641-.023l1.735.089l-.035.694l-1.735-.09zm-1.08-.055l.645.033l-.036.694l-.61-.033l-1.09.055l-.035-.694z%22/%3E%3Cg%20fill-opacity=%22.56%22%3E%3Cpath%20fill=%22%23004cff%22%20d=%22m128.011%20128.003l26.82-8.538l.037.075l.113.376l.038.188l.113.376l.037.188l.113.377l.151.601l.112.527l.113.602l.076.451l.037.188l.038.376v.188l.075.452v.188l.038.376l.037.188l.038.376l.037.264v.263l.038.376v1.73h-27.835z%22/%3E%3Cpath%20fill=%22%23ceff29%22%20d=%22m128.011%20128.003l30.168-78.84l1.504.564l1.505.602l.225.113l1.204.526l.226.113l1.429.677l1.655.828l1.129.602l.451.263l.94.489l.452.263l1.128.64l.226.15l1.354.828l1.354.827l.226.151l1.128.752l.226.15l1.316.903l1.317.903l.226.15l1.053.753l.376.3l.828.64l.376.376l.376.376l-52.097%2065.337z%22/%3E%3Cpath%20fill=%22%23ff6800%22%20d=%22M128.011%20128.003L55.904%2041.602l1.655-1.354l2.069-1.655l1.279-.94l.376-.301l1.279-.941l.865-.602l.865-.601l.865-.602l.865-.602l1.317-.865l.451-.301l1.354-.828l.452-.263l1.88-1.128l1.881-1.054l2.332-1.278l1.43-.753l.489-.225l1.88-.941l1.881-.903l2.445-1.053l1.505-.602l.489-.188l1.956-.752l1.993-.752l2.52-.865l1.505-.489l.489-.151l2.031-.602l2.031-.564l2.558-.677l1.505-.376l.526-.113l24.826%20108.631z%22/%3E%3Cpath%20fill=%22%23ffc400%22%20d=%22m128.011%20128.003l-96.895%2017.566l-.113-.601l-.188-1.204l-.188-1.241l-.075-.602l-.151-1.242l-.075-.601l-.151-1.242l-.075-.602l-.188-1.88l-.15-1.881l-.113-1.881l-.038-.602l-.037-1.241v-.602l-.038-1.241v-3.686l.038-1.242l.037-.601l.075-1.242l.076-1.241v-.602l.113-1.241l.075-.602l.113-1.241l.15-1.241l.075-.602l.151-1.242l.075-.601l.188-1.242l.113-.602l.376-1.88l.376-1.806l.376-1.805l.151-.602l.301-1.204l.15-.602l.301-1.203l.151-.602l.376-1.204l.376-1.203l.188-.602l.376-1.129l.188-.602l.376-1.128l.376-1.128l.226-.565l.376-1.128l.226-.564l.451-1.129l.226-.564l.752-1.73l.753-1.693l.752-1.693l.263-.564l87.831%2042.279z%22/%3E%3Cpath%20fill=%22%2329ffce%22%20d=%22M128.011%20128.003L81.52%20159.675l-.188-.301l-.452-.677l-.188-.301l-.376-.602l-.226-.376l-.376-.602l-.226-.376l-.301-.527l-.263-.451l-.301-.527l-.263-.451l-.263-.451l-.301-.565l-.226-.489l-.263-.564l50.178-24.186z%22/%3E%3Cpath%20fill=%22%237dff7a%22%20d=%22m128.011%20128.003l11.774%2069.362l-1.354.226h-.264l-1.128.15l-.263.038l-1.129.113h-.263l-1.128.112l-.264.038l-1.128.075h-.264l-1.128.075h-.564l-.828.038h-4.137l-1.129-.038h-.263l-1.129-.075h-.263l-1.128-.075l-.565-.038l-.564-.037h-.827l-.828-.113l-.564-.075l-.828-.113h-.564l-.827-.113l-.527-.075l-.827-.151l-.527-.113l-.828-.15l-.526-.113l-1.129-.226l15.498-67.894z%22/%3E%3Cpath%20fill=%22%23ff6800%22%20d=%22m128.011%20128.003l88.621%2069.4l-1.317%201.655l-1.504%201.88l-1.392%201.618l-1.58%201.768l-1.504%201.504l-1.655%201.693l-1.505%201.504l-1.73%201.656l-1.58%201.429l-1.806%201.58l-1.617%201.354l-1.241%201.015l-69.437-87.191z%22/%3E%3C/g%3E%3Cpath%20d=%22m155.438%20119.255l-.282-.563l-28.446%209.057l1.296%201.08h28.703v-2.368l-.04-.44l.002-.2l-.044-.353l-.034-.35l-.047-.249l-.028-.314l.003-.125l-.009-.105l-.067-.396v-.139l-.04-.44l-.047-.249l-.072-.431l-.115-.614l-.116-.543l-.155-.623l-.12-.405l-.024-.13l-.127-.434l-.023-.13l-.128-.434zm-1.034%201.013l.117.395l.023.13l.127.435l.143.573l.108.506l.11.585l.072.439l.042.208l.028.315l-.003.124l.008.105l.067.401v.134l.04.44l.048.25l.028.314l.04.29l-.006.173l.041.44l-.003%201.029h-23.91z%22/%3E%3Cpath%20d=%22m159.92%2049.135l-2.111-.791l-30.393%2079.431l1.157.528l.272-.51l52.417-65.739l-1.155-1.155l-.889-.693l-.368-.294l-1.08-.773l-.243-.163l-2.626-1.8l-1.587-1.058l-2.73-1.669l-.204-.137l-1.168-.663l-.444-.26l-.968-.504l-.424-.248l-1.15-.614l-1.67-.835l-1.441-.683l-.214-.107l-1.233-.54l-.196-.1zm-1.374.847l.913.342l1.491.597l.178.09l1.233.541l.196.1l1.442.682l1.642.822l1.114.594l.43.251l.968.504l.424.249l1.135.643l.187.126l2.73%201.669l1.558%201.04l2.626%201.8l.232.156l1.037.74l.348.28l.836.646l.289.295l-49.343%2061.882z%22/%3E%3Cpath%20d=%22M128.367%20126.763L103.403%2017.526l-1.141.245l-1.526.38l-2.566.68l-2.039.566l-2.042.605l-.495.152l-1.514.492l-2.53.869l-2.012.759l-2.449.941l-1.512.605l-2.46%201.06l-1.905.914l-1.89.944l-.471.218l-1.46.766l-2.34%201.285l-1.887%201.056l-1.897%201.138l-.444.259l-1.366.834l-.472.314l-1.313.863l-3.475%202.417l-1.292.95l-.397.317l-1.258.924l-2.09%201.671l-2.158%201.766l74.27%2088.992zM102.44%2019.038l24.338%20106.494l-69.973-83.845l1.157-.946l2.063-1.65l1.259-.925l.396-.317l1.259-.924l3.447-2.398l1.302-.855l.455-.304l1.333-.814l.44-.256l1.888-1.133l1.864-1.043l2.327-1.277l1.42-.747l.46-.21l1.898-.95l1.871-.898l2.422-1.042l1.489-.596l2.437-.937l1.99-.751l2.502-.859l1.494-.485l.48-.148l2.025-.6l2.02-.56l2.55-.676z%22/%3E%3Cpath%20d=%22m127.353%20127.039l-88.38-42.545l-.536%201.149l-1.51%203.396l-.754%201.735l-.91%202.274l-.39%201.164l-.212.529l-.765%202.292l-.192.613l-.372%201.117l-.944%203.02l-1.064%204.25l-.758%203.635l-.377%201.885l-.114.61l-.192%201.263l-.454%203.705l-.115%201.26l-.073.58l-.115%201.264l-.002.66l-.187%203.044l-.039%201.261v3.706l.038%201.26v.583l.038%201.26l.15%202.502l.152%201.894l.19%201.893l.528%204.304l.19%201.257l.189%201.207l.232%201.244l99.644-18.065zm-87.77-40.837l86.294%2041.54l-94.252%2017.087l-.181-1.164l-.188-1.238l-.448-3.667l-.076-.605l-.186-1.865l-.15-1.868l-.15-2.471l-.036-1.221v-.583l-.038-1.26v-3.667l.038-1.222l.187-3.065l.001-.64l.11-1.184l.074-.58l.115-1.263l.223-1.822l.15-1.244l.076-.6l.186-1.224l.109-.58l.374-1.873l.752-3.606l1.047-4.189l.93-2.973l.373-1.117l.192-.613l.749-2.246l.212-.529l.39-1.164l.89-2.221l.744-1.713z%22/%3E%3Cpath%20d=%22m127.76%20127.417l-.527.226l-50.77%2024.471l.753%201.622l.318.597l.538.924l.298.521l.266.457l.298.521l.233.388l.382.612l.22.366l.57.913l.462.693l.529.847l47.04-32.045zm-7.033%204.776L81.7%20158.78l-.29-.437l-.554-.887l-.22-.366l-.382-.612l-.22-.366l-.294-.515l-.266-.456l-.298-.522l-.53-.907l-.288-.543l-.208-.455z%22/%3E%3Cpath%20d=%22m140.52%20197.889l-12.207-71.915l-1.286%202.572l-.051.143l-15.643%2068.533l1.77.354l.518.111l.847.155l.507.109l.847.154l.551.079l.832.113l.65.006l.741.107l1.392.188l.914.006l2.214.15h.306l1.086.074l.306.002l1.107.037h4.159l.856-.038h.535l1.171-.076l.221.002l1.171-.077l.311-.043l1.102-.11l.2.004l1.192-.116l.29-.041l1.122-.15l.18.006l.104-.009zm-12.697-67.184l11.225%2066.136l-.673.112h-.208l-1.213.156l-.269.039l-1.102.11l-.2-.004l-1.192.116l-.29.041l-1.08.07l-.221-.001l-1.171.076l-.522-.001l-.856.038h-4.109l-1.107-.038h-.285l-1.086-.074l-.305-.001l-2.215-.15h-.87l-.741-.108l-1.392-.188l-.65-.006l-1.264-.181l-.804-.147l-.507-.109l-.847-.154l-.507-.11l-.496-.098z%22/%3E%3Cpath%20d=%22m128.404%20127.501l-.874.92l.752.866l69.822%2087.675l1.74-1.425l1.624-1.359l1.816-1.588l1.588-1.437l1.743-1.667l1.515-1.514l1.66-1.698l1.5-1.5l1.604-1.794l1.4-1.626l1.518-1.898l1.718-2.16zm3.652%204.478l83.676%2065.529l-.916%201.153l-1.504%201.88l-1.377%201.599l-1.572%201.759l-1.48%201.479l-1.66%201.697l-1.5%201.5l-1.72%201.645l-1.566%201.417l-1.798%201.573l-1.607%201.345l-.736.602z%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Matplotlib</span>
              </li>
              <!-- seaborn: official mark (svg-logos) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221em%22%20height=%221em%22%20viewBox=%220%200%20256%20256%22%3E%3Cpath%20fill=%22%23fff%22%20d=%22M128.902%202.393a124.7%20124.7%200%200%200-124.7%20124.7a124.7%20124.7%200%200%200%20124.7%20124.698A124.7%20124.7%200%200%200%20253.59%20128.676l.01-1.584l-.01-1.584A124.7%20124.7%200%200%200%20128.902%202.393%22/%3E%3Cg%20fill=%22%23afdad2%22%20stroke=%22%23fff%22%20stroke-width=%22.25%22%3E%3Cpath%20d=%22M100.427%2073.98a4.803%204.803%200%201%200%200-9.606a4.803%204.803%200%200%200%200%209.606Zm-10.343%207.242a4.652%204.652%200%201%200%200-9.304a4.652%204.652%200%200%200%200%209.304Zm-9.949%204.608a4.38%204.38%200%201%200%200-8.76a4.38%204.38%200%200%200%200%208.76Zm29.017-17.572a4.946%204.946%200%201%200%200-9.89a4.946%204.946%200%200%200%200%209.89ZM72.67%2075.444a3.323%203.323%200%201%200%200-6.646a3.323%203.323%200%200%200%200%206.646Zm-8.205%2018.204a3.948%203.948%200%201%200%200-7.896a3.948%203.948%200%200%200%200%207.896Zm5.022-31.26a4.757%204.757%200%201%200%200-9.515a4.757%204.757%200%200%200%200%209.515Zm12.837%208.902a3.68%203.68%200%201%200%200-7.358a3.68%203.68%200%200%200%200%207.359Zm63.444-10.98a4.302%204.302%200%201%200%200-8.605a4.302%204.302%200%200%200%200%208.605ZM55.535%2083.116a2.608%202.608%200%201%200%200-5.216a2.608%202.608%200%200%200%200%205.216ZM64.2%2080.66a3.095%203.095%200%201%200%200-6.189a3.095%203.095%200%200%200%200%206.19Zm-15.801-9.806a4.103%204.103%200%201%200%200-8.205a4.103%204.103%200%200%200%200%208.205Zm16.141-1.808a2.139%202.139%200%201%200%200-4.277a2.139%202.139%200%200%200%200%204.277Zm28.635-3.334a3.992%203.992%200%201%200%200-7.985a3.992%203.992%200%200%200%200%207.985Zm30.33%202.311a3.446%203.446%200%201%200%200-6.891a3.446%203.446%200%200%200%200%206.89Zm6.307-21.497a2.255%202.255%200%201%200%200-4.51a2.255%202.255%200%200%200%200%204.51Zm7.331%2012.982a3.768%203.768%200%201%200%200-7.536a3.768%203.768%200%200%200%200%207.536ZM99.5%2057.31a3.872%203.872%200%201%200%200-7.744a3.872%203.872%200%200%200%200%207.744ZM50.998%2094.521a3.142%203.142%200%201%200%200-6.284a3.142%203.142%200%200%200%200%206.284Z%22/%3E%3Cpath%20d=%22M154.48%2061.132a4.785%204.785%200%201%200%200-9.57a4.785%204.785%200%200%200%200%209.57Zm-46.171-3.241a4.392%204.392%200%201%200%200-8.784a4.392%204.392%200%200%200%200%208.784Zm-51.029%203.54a4.072%204.072%200%201%200%200-8.144a4.072%204.072%200%200%200%200%208.144Zm22.662-10.513a4.708%204.708%200%201%200%200-9.416a4.708%204.708%200%200%200%200%209.416Zm88.325%206.34a2.908%202.908%200%201%200%200-5.816a2.908%202.908%200%200%200%200%205.816ZM66.977%2045.382a3.7%203.7%200%201%200%200-7.398a3.7%203.7%200%200%200%200%207.398ZM83.658%2061.95a3.148%203.148%200%201%200%200-6.296a3.148%203.148%200%200%200%200%206.296Zm7.542-6.832a3.199%203.199%200%201%200-.001-6.397a3.199%203.199%200%200%200%200%206.397Zm-49.398%208.125a3.22%203.22%200%201%200%200-6.44a3.22%203.22%200%200%200%200%206.44Zm8.868-12.521a2.954%202.954%200%201%200%200-5.908a2.954%202.954%200%200%200%200%205.908Zm68.154%209.171a2.476%202.476%200%201%200%200-4.953a2.476%202.476%200%200%200%200%204.953ZM39.53%2079.544a4.092%204.092%200%201%200%200-8.185a4.092%204.092%200%200%200%200%208.185Zm-9.14-6.9a3.077%203.077%200%201%200%200-6.153a3.077%203.077%200%200%200%200%206.153Zm96.879-13.47a3.095%203.095%200%201%200%200-6.19a3.095%203.095%200%200%200%200%206.19ZM56.914%2075.243a4.77%204.77%200%201%200%200-9.542a4.77%204.77%200%200%200%200%209.542Z%22/%3E%3Cpath%20d=%22M162.01%2053.552a4.783%204.783%200%201%200%200-9.565a4.783%204.783%200%200%200%200%209.565ZM42.067%2098.617a2.776%202.776%200%201%200%200-5.552a2.776%202.776%200%200%200%200%205.552Zm69.34-54.147a3.817%203.817%200%201%200%200-7.633a3.817%203.817%200%200%200%200%207.633Zm79.294%205.256a3.899%203.899%200%201%200%200-7.798a3.899%203.899%200%200%200%200%207.798Zm-51.863-1.986a3.104%203.104%200%201%200%200-6.21a3.104%203.104%200%200%200%200%206.21Zm-67.68%2040.953a4.047%204.047%200%201%200%200-8.095a4.047%204.047%200%200%200%200%208.095Zm78.208-39.617a3.875%203.875%200%201%200%200-7.75a3.875%203.875%200%200%200%200%207.75Zm27.438%203.777a3.211%203.211%200%201%200%200-6.423a3.211%203.211%200%200%200%200%206.423Zm30.314%206.96a2.895%202.895%200%201%200%200-5.79a2.895%202.895%200%200%200%200%205.79ZM98.802%2038.544a2.495%202.495%200%201%200%200-4.99a2.495%202.495%200%200%200%200%204.99Zm22.683-6.848a3.652%203.652%200%201%200%200-7.305a3.652%203.652%200%200%200%200%207.305Zm84.987%2019.578a4.812%204.812%200%201%200%200-9.624a4.812%204.812%200%200%200%200%209.624Zm-90.498%201.966a4.547%204.547%200%201%200%200-9.095a4.547%204.547%200%200%200%200%209.094Zm16.823-17.041a4.536%204.536%200%201%200%200-9.072a4.536%204.536%200%200%200%200%209.072Zm39.323%205.526a4.7%204.7%200%201%200%200-9.399a4.7%204.7%200%200%200%200%209.399Zm48.649%2029.541a4.45%204.45%200%201%200%200-8.898a4.45%204.45%200%200%200%200%208.898ZM120.458%2017.405a2.54%202.54%200%201%200%200-5.08a2.54%202.54%200%200%200%200%205.08Z%22/%3E%3Cpath%20d=%22M161.022%2044.369a4.266%204.266%200%201%200%200-8.531a4.266%204.266%200%200%200%200%208.531Zm-5.707-8.193a3.443%203.443%200%201%200%200-6.886a3.443%203.443%200%200%200%200%206.886Zm-17.302-7.496a4.418%204.418%200%201%200%200-8.836a4.418%204.418%200%200%200%200%208.836ZM89.282%2046.695a4.952%204.952%200%201%200%200-9.905a4.952%204.952%200%200%200%200%209.905Zm-30.553-7.292a2.697%202.697%200%201%200%200-5.394a2.697%202.697%200%200%200%200%205.394Zm12.821-1.809a3.496%203.496%200%201%200%200-6.992a3.496%203.496%200%200%200%200%206.992Zm117.466%2021.181a4.31%204.31%200%201%200%200-8.619a4.31%204.31%200%200%200%200%208.619ZM141.738%2036.06a2.393%202.393%200%201%200%200-4.786a2.393%202.393%200%200%200%200%204.786Zm-50.814.482a4.539%204.539%200%201%200%200-9.078a4.539%204.539%200%200%200%200%209.078ZM24.326%2092.178a3.946%203.946%200%201%200%200-7.892a3.946%203.946%200%200%200%200%207.892Zm10.512%201.362a4.585%204.585%200%201%200%200-9.17a4.585%204.585%200%200%200%200%209.17Zm37.049-40.42a4.412%204.412%200%201%200%200-8.824a4.412%204.412%200%200%200%200%208.825ZM25.623%2082.356a3.42%203.42%200%201%200%200-6.84a3.42%203.42%200%200%200%200%206.84Zm137.891-49.643a3.742%203.742%200%201%200%200-7.485a3.742%203.742%200%200%200%200%207.485ZM59.334%2048.427a3.405%203.405%200%201%200%200-6.811a3.405%203.405%200%200%200%200%206.81Z%22/%3E%3Cpath%20d=%22M42.825%2089.445a4.776%204.776%200%201%200%200-9.553a4.776%204.776%200%200%200%200%209.553Zm155.259-32.502a4.68%204.68%200%201%200%200-9.359a4.68%204.68%200%200%200%200%209.36Zm16.871-.557a3.219%203.219%200%201%200%200-6.437a3.219%203.219%200%200%200%200%206.437ZM103.689%2048.42a3.585%203.585%200%201%200%200-7.17a3.585%203.585%200%200%200%200%207.17Zm78.693-4.03a3.003%203.003%200%201%200%200-6.005a3.003%203.003%200%200%200%200%206.005Zm-1.29-7.523a4.897%204.897%200%201%200%200-9.794a4.897%204.897%200%200%200%200%209.794Zm-60.374%208.346a4.378%204.378%200%201%200%200-8.757a4.378%204.378%200%200%200%200%208.757Zm92.517%2021.163a3.756%203.756%200%201%200%200-7.512a3.756%203.756%200%200%200%200%207.512ZM33.938%20100.288a2.203%202.203%200%201%200%200-4.406a2.203%202.203%200%200%200%200%204.406Zm46.295-61.082a4.113%204.113%200%201%200%200-8.226a4.113%204.113%200%200%200%200%208.226Zm30.02-6.706a2.938%202.938%200%201%200%200-5.876a2.938%202.938%200%200%200%200%205.876Zm85.254%209.046a3.696%203.696%200%201%200%200-7.393a3.696%203.696%200%200%200%200%207.393Zm-93.464-14.978a4.596%204.596%200%201%200%200-9.193a4.596%204.596%200%200%200%200%209.193Z%22/%3E%3Cpath%20d=%22M174.151%2030.958a4.25%204.25%200%201%200%200-8.501a4.25%204.25%200%200%200%200%208.5Zm-92.824-4.532a3.405%203.405%200%201%200%200-6.81a3.405%203.405%200%200%200%200%206.81Zm8.176-2.632a3.756%203.756%200%201%200%200-7.513a3.756%203.756%200%200%200%200%207.513Zm57.896-4.708a4.407%204.407%200%201%200%200-8.814a4.407%204.407%200%200%200%200%208.814Zm-17.707.934a3.43%203.43%200%201%200%200-6.86a3.43%203.43%200%200%200%200%206.86Zm26.508%204.186a2.623%202.623%200%201%200%200-5.246a2.623%202.623%200%200%200%200%205.246Z%22/%3E%3Cpath%20d=%22M147.442%2028.232a4.864%204.864%200%201%200%200-9.727a4.864%204.864%200%200%200%200%209.727Zm19.303-4.719a3.361%203.361%200%201%200%200-6.723a3.361%203.361%200%200%200%200%206.723ZM15.926%20105.501a4.222%204.222%200%201%200%200-8.444a4.222%204.222%200%200%200%200%208.444Zm95.796-82.278a2.273%202.273%200%201%200%200-4.546a2.273%202.273%200%200%200%200%204.546ZM189.81%2033.63a2.743%202.743%200%201%200%200-5.487a2.743%202.743%200%200%200%200%205.486Zm-51.268-13.723a3.967%203.967%200%201%200%200-7.934a3.967%203.967%200%200%200%200%207.934ZM47.95%2080.147a4.57%204.57%200%201%200%200-9.142a4.57%204.57%200%200%200%200%209.142Z%22/%3E%3C/g%3E%3Cpath%20fill=%22%23fff%22%20d=%22m174.343%2058.56l-4.717-.112l-4.718.108l-4.717.328l-4.715.543l-4.71.753l-4.706.951l-4.698%201.14l-4.691%201.314l-4.684%201.474l-4.676%201.616l-4.667%201.741l-4.66%201.848l-4.653%201.936l-4.645%202.005l-4.639%202.056l-4.632%202.087l-9.246%204.2l-4.614%202.081l-4.61%202.048l-4.605%202.002l-4.6%201.945l-4.596%201.878l-4.593%201.801l-4.59%201.72l-4.587%201.63l-4.585%201.538l-4.583%201.444l-4.581%201.348l-4.582%201.252l-4.58%201.158l-4.581%201.064l-4.582.974l-4.582.886l-4.584.804l-5.028.795l-.222%201.53a122.4%20122.4%200%200%200-.496%2031.246l.32%202.843l6.64-2.947l4.63-2.088l9.246-4.2l4.614-2.08l4.608-2.042l4.602-1.986l4.594-1.912l4.588-1.82l4.58-1.708l4.572-1.58l4.564-1.437l4.557-1.277l4.549-1.103l4.541-.92l4.535-.723l4.53-.522l4.525-.315l4.523-.104l4.522.109l4.522.318l4.526.526l4.53.727l4.534.921l4.542%201.105l4.549%201.277l4.556%201.436l4.564%201.579l4.573%201.707l4.58%201.817l4.587%201.91l4.595%201.983l4.601%202.04l4.608%202.076l9.235%204.195l4.625%202.086l4.63%202.057l4.636%202.016l4.64%201.962l4.643%201.897l4.647%201.823l4.65%201.742l4.654%201.655l4.655%201.563l4.657%201.468l4.658%201.371l4.66%201.274l4.658%201.178l4.66%201.083l6.552%201.395l.544-1.87a122.4%20122.4%200%200%200%204.866-32.645l.01-1.542l-.01-1.554l-.032-1.664a122.4%20122.4%200%200%200-9.274-43.627l-.423-1.01l-.756-1.748l-4.763-2.142l-4.63-2.052l-4.639-2.002l-4.645-1.934l-4.653-1.845l-4.66-1.74l-4.667-1.615l-4.676-1.473l-4.684-1.314l-4.69-1.141l-4.7-.954l-4.704-.755l-4.71-.547zm-4.766%201.985l4.62.108l4.62.323l4.62.535l4.62.74l4.62.936l4.62%201.122l4.62%201.295l4.62%201.455l4.62%201.598l4.62%201.724l4.62%201.833l4.62%201.922l4.62%201.995l4.62%202.047l4.024%201.81a120.3%20120.3%200%200%201%209.955%2044.845l.032%201.636l.01%201.528l-.01%201.528a120.3%20120.3%200%200%201-4.783%2032.085l-4.608-.98l-4.62-1.074l-4.62-1.168l-4.62-1.263l-4.62-1.36l-4.62-1.455l-4.62-1.551l-4.62-1.643l-4.62-1.73l-4.62-1.813l-4.62-1.887l-4.62-1.953l-4.62-2.01l-4.62-2.052l-4.62-2.083l-9.24-4.198l-4.62-2.082l-4.62-2.047l-4.62-1.994l-4.62-1.923l-4.62-1.833l-4.62-1.724l-4.62-1.598l-4.62-1.454l-4.62-1.296l-4.62-1.122l-4.62-.936l-4.62-.74l-4.62-.535l-4.62-.323l-4.62-.108l-4.62.108l-4.62.323l-4.62.535l-4.62.74l-4.62.936l-4.62%201.122l-4.62%201.296l-4.62%201.454l-4.62%201.598l-4.62%201.724l-4.62%201.833l-4.62%201.923l-4.62%201.994l-4.62%202.047l-4.62%202.082l-9.24%204.198l-4.62%202.083l-4.025%201.787a120.3%20120.3%200%200%201%20.488-30.712l3.536-.559l4.62-.81l4.62-.895l4.62-.983l4.62-1.073l4.62-1.168l4.62-1.263l4.62-1.36l4.62-1.456l4.62-1.55l4.62-1.643l4.62-1.73l4.62-1.813l4.62-1.887l4.62-1.954l4.62-2.008l4.62-2.053l4.62-2.083l9.24-4.198l4.62-2.082l4.62-2.047l4.62-1.995l4.62-1.922l4.62-1.833l4.62-1.724l4.62-1.598l4.62-1.455l4.62-1.295l4.62-1.122l4.62-.937l4.621-.74l4.62-.534l4.62-.323z%22/%3E%3Cpath%20fill=%22%237db0bc%22%20stroke=%22%23fff%22%20d=%22m169.577%2060.045l4.643.108l4.643.325l4.642.537l4.641.743l4.64.94l4.638%201.127l4.636%201.3l4.634%201.46l4.632%201.601l4.636%201.73l4.627%201.836l4.626%201.925l4.625%201.997l4.623%202.048l4.201%201.893a120.8%20120.8%200%200%201%2010.087%2045.827l.017%201.024l.01%201.534l-.01%201.531a120.8%20120.8%200%200%201-4.933%2032.663l-5.07-1.077l-4.63-1.076l-4.63-1.17l-4.629-1.266l-4.63-1.363l-4.628-1.458l-4.628-1.554l-4.628-1.646l-4.627-1.733l-4.627-1.815l-4.626-1.89l-4.624-1.955l-4.624-2.01l-4.622-2.054l-4.622-2.084l-9.238-4.197l-4.618-2.08l-4.615-2.046l-4.614-1.992l-4.612-1.92l-4.61-1.828l-4.615-1.722l-4.608-1.594l-4.606-1.45l-4.604-1.291l-4.602-1.118l-4.6-.932l-4.6-.737l-4.597-.532l-4.598-.321l-4.596-.108l-4.597.108l-4.597.321l-4.598.532l-4.6.737l-4.6.932l-4.602%201.118l-4.604%201.29l-4.606%201.451l-4.607%201.594l-4.605%201.718l-4.612%201.83l-4.614%201.92l-4.616%201.992l-4.617%202.046l-4.619%202.081l-9.241%204.199l-4.622%202.084l-4.647%202.065a120.8%20120.8%200%200%201%20.465-31.882l3.892-.617l4.611-.809l4.612-.892l4.61-.98l4.611-1.072l4.61-1.165l4.611-1.26l4.611-1.358l4.612-1.453l4.611-1.547l4.612-1.64l4.613-1.728l4.614-1.81l4.614-1.885l4.615-1.951l4.617-2.007l4.617-2.052l4.619-2.083l9.241-4.198l4.623-2.083l4.625-2.05l4.626-1.996l4.627-1.926l4.63-1.836l4.626-1.727l4.632-1.602l4.634-1.459l4.636-1.3l4.638-1.126l4.64-.94l4.64-.744l4.643-.537l4.643-.325z%22/%3E%3Cpath%20fill=%22%235c7da2%22%20d=%22m95.657%20115.985l4.62.108l4.62.323l4.62.535l4.62.74l4.62.936l4.62%201.122l4.62%201.296l4.62%201.454l4.62%201.598l4.62%201.724l4.62%201.833l4.62%201.923l4.62%201.994l4.62%202.047l4.62%202.082l4.62%202.099l4.62%202.099l4.62%202.083l4.62%202.053l4.62%202.009l4.62%201.953l4.62%201.887l4.62%201.813l4.62%201.73l4.62%201.643l4.62%201.55l4.62%201.457l4.62%201.36l4.62%201.262l4.62%201.168l4.62%201.074l3.955.84a120.28%20120.28%200%200%201-68.806%2075.342a120.284%20120.284%200%200%201-157.154-65.096a120.3%20120.3%200%200%201-8.133-30.376l3.757-1.669l4.62-2.083l4.62-2.1l4.62-2.098l4.62-2.082l4.62-2.047l4.62-1.994l4.62-1.923l4.62-1.833l4.62-1.724l4.62-1.598l4.62-1.454l4.62-1.296l4.62-1.122l4.62-.936l4.62-.74l4.62-.535l4.62-.323z%22/%3E%3Cpath%20fill=%22%23444876%22%20d=%22M104.897%20147.13v15.493h27.72v21.396h27.72v14.634h27.72v6.177h27.72v5.399a120.28%20120.28%200%200%201-133.81%2028.893a120.28%20120.28%200%200%201-60.231-54.77v-14.434h27.72V150.61h27.72v-3.48z%22/%3E%3Cpath%20fill=%22%23fff%22%20d=%22M105.843%20146.184v15.493h27.72v21.395h27.72v14.635h27.72v6.177h27.72l.002%205.322q-.936%201.02-1.895%202.023l-.001-5.454h-25.826v25.883q-.942.555-1.894%201.092v-33.151l-25.826-.001v43.982q-.945.273-1.894.529v-59.145h-25.826v63.185q-.947.043-1.894.073v-84.653h-25.826v82.65q-.949-.177-1.895-.37l.001-97.774H78.122v1.59h.001v87.785q-.952-.433-1.895-.883l.001-85.01H50.402v17.414h.001l-.001%2050.93a120%20120%200%200%201-1.893-1.631v-47.406H22.682l-.001%2015.236q-.976-1.769-1.893-3.571l.002-13.558h27.72v-19.306h27.72v-3.481z%22/%3E%3Cpath%20fill=%22%23444876%22%20d=%22M127.997%200a128%20128%200%200%201%20127.986%20126.37l.01%201.627l-.01%201.626a128%20128%200%200%201-127.986%20126.37A128%20128%200%200%201%200%20127.998A128%20128%200%200%201%20127.997%200m0%204.203A123.797%20123.797%200%200%200%204.203%20127.997A123.797%20123.797%200%200%200%20127.997%20251.79A123.797%20123.797%200%200%200%20251.78%20129.57l.01-1.573l-.01-1.573A123.797%20123.797%200%200%200%20127.997%204.203%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">seaborn</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/plotly/3f4f75" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Plotly</span>
              </li>

              <!-- statsmodels: drawn mark (no official icon) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%2310233a%22/%3E%3Cpath%20d=%22M44%20182%20L196%2062%22%20stroke=%22%238ab8e6%22%20stroke-width=%2214%22%20stroke-linecap=%22round%22/%3E%3Cg%20fill=%22%233a8fd9%22%3E%3Ccircle%20cx=%2262%22%20cy=%22150%22%20r=%2214%22/%3E%3Ccircle%20cx=%2298%22%20cy=%22160%22%20r=%2214%22/%3E%3Ccircle%20cx=%22116%22%20cy=%22112%22%20r=%2214%22/%3E%3Ccircle%20cx=%22152%22%20cy=%22118%22%20r=%2214%22/%3E%3Ccircle%20cx=%22176%22%20cy=%2270%22%20r=%2214%22/%3E%3C/g%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">statsmodels</span>
              </li>
              <!-- python-Levenshtein: drawn mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%231f2430%22/%3E%3Cg%20fill=%22%23e5c07b%22%3E%3Crect%20x=%2238%22%20y=%2260%22%20width=%2238%22%20height=%2238%22%20rx=%228%22/%3E%3Crect%20x=%2286%22%20y=%2260%22%20width=%2238%22%20height=%2238%22%20rx=%228%22/%3E%3Crect%20x=%22164%22%20y=%2260%22%20width=%2238%22%20height=%2238%22%20rx=%228%22/%3E%3C/g%3E%3Crect%20x=%22124%22%20y=%2260%22%20width=%2238%22%20height=%2238%22%20rx=%228%22%20fill=%22%23e06c75%22%20transform=%22translate%284%200%29%22%20opacity=%220%22/%3E%3Cg%20fill=%22%2361afef%22%3E%3Crect%20x=%2238%22%20y=%22142%22%20width=%2238%22%20height=%2238%22%20rx=%228%22/%3E%3Crect%20x=%2286%22%20y=%22142%22%20width=%2238%22%20height=%2238%22%20rx=%228%22/%3E%3Crect%20x=%22164%22%20y=%22142%22%20width=%2238%22%20height=%2238%22%20rx=%228%22/%3E%3C/g%3E%3Crect%20x=%22125%22%20y=%22142%22%20width=%2238%22%20height=%2238%22%20rx=%228%22%20fill=%22%23e06c75%22/%3E%3Cpath%20d=%22M144%2064v66m-16-16%2016%2016%2016-16%22%20fill=%22none%22%20stroke=%22%23e06c75%22%20stroke-width=%2210%22%20stroke-linecap=%22round%22%20stroke-linejoin=%22round%22%20transform=%22translate%280%20-6%29%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Levenshtein</span>
              </li>
            </ul>
          </div>

          <!-- ── Dev Toolchain ────────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Dev Toolchain</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/pytest/0a9edc" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">pytest</span>
              </li>
              <!-- tox: official mark (vscode-icons) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221em%22%20height=%221em%22%20viewBox=%220%200%2032%2032%22%3E%3Cpath%20fill=%22%23769788%22%20d=%22M21.68%2027.41c-.078-.083-.145-.223-.235-.24c-2.108-.405-4.187-.962-6.326-1.194L15.826%2030h2.144c.08-.214.292-.1.429-.176z%22/%3E%3Cpath%20fill=%22%238ba97b%22%20d=%22M15.119%2025.976q-.009-.071-.015-.141c-1.86.009-3.713-.126-5.564-.286l-.013-.006c1.1%201.006%202.186%202.021%203.3%203.013a8%208%200%200%201%201.287%201.316a.4.4%200%200%201%200%20.128h1.715l-.707-4.024Z%22/%3E%3Cpath%20fill=%22%23555f61%22%20d=%22M30%2015.335a.5.5%200%200%200-.037-.119q-2.682-.865-5.363-1.733c-1.027-.336-1.024-.342-.4-1.2l3.2-4.388a4.4%204.4%200%200%200-.969-1.181c-2.456.814-4.943%201.517-7.442%202.178l-.037-.009l.018.148c1.59%201.3%203.092%202.707%204.553%204.153q-.229%202.184-.46%204.367c-.081.751-.168%201.5-.252%202.253h.028c2.371-.914%204.7-1.931%207.112-2.743l.049-.256z%22/%3E%3Cpath%20fill=%22%237e813d%22%20d=%22M10.819%208.455a1.38%201.38%200%200%200%20.9.143a50%2050%200%200%201%205.19.206a11.7%2011.7%200%200%201%202.045.081l.037.009q-.579-2.155-1.156-4.312a16%2016%200%200%201-.751-1.682a.95.95%200%200%200-1.149-.767a6%206%200%200%201-.848-.015q.096-.019.2-.034a2%202%200%200%200-.2.034a.13.13%200%200%200-.115.025l-3.78%205.709c-.131.194-.249.4-.373.603%22/%3E%3Cpath%20fill=%22%23abb130%22%20d=%22m10.666%208.609l.153-.154c.124-.2.242-.409.373-.607q1.889-2.856%203.78-5.709a7.2%207.2%200%200%200-2.3.293A13.08%2013.08%200%200%200%205.5%206.859l5.162%201.75Z%22/%3E%3Cpath%20fill=%22%23c2ca37%22%20d=%22M6.963%2014.968c.117.283.277.547.417.82l3-6.484c.089-.192.2-.373.3-.559a1%201%200%200%200-.016-.136L5.5%206.859a6%206%200%200%200-1.235%201.6z%22/%3E%3Cpath%20fill=%22%23587789%22%20d=%22M26.005%2022.915c-1.02-1.03-2.057-2.041-3.16-2.981a26%2026%200%200%200-.437%203.175c-.176%201.273-.3%202.554-.445%203.832a.58.58%200%200%201-.283.469l-3.28%202.414a13.8%2013.8%200%200%200%205.057-1.953a11.7%2011.7%200%200%200%203.94-3.746a5.5%205.5%200%200%201-1.392-1.21%22/%3E%3Cpath%20fill=%22%23bcd05f%22%20d=%22m9.527%2025.543l.013.006l-.01-.143c-.623-2.251-1.033-4.551-1.56-6.823c-.205-.881-.374-1.77-.559-2.656H7.38l-.121.009c-.374%201.388-1.022%202.671-1.522%204.01c-.359.961-.779%201.9-1.165%202.851c-.1.243-.151.511-.444.606A9.4%209.4%200%200%200%205.95%2025.7c1.197.063%202.383-.131%203.577-.157%22/%3E%3Cpath%20fill=%22%232e4880%22%20d=%22M22.845%2019.933c1.1.94%202.14%201.951%203.16%202.981a5.5%205.5%200%200%200%201.391%201.21a12.04%2012.04%200%200%200%202.555-7.065c-2.41.812-4.741%201.829-7.112%202.743a1%201%200%200%200%20.006.131%22/%3E%3Cpath%20fill=%22%23364673%22%20d=%22M24.6%2013.483q2.679.873%205.363%201.733A12.52%2012.52%200%200%200%2027.4%207.9l-3.2%204.388c-.629.853-.632.859.4%201.195%22/%3E%3Cpath%20fill=%22%23d4e64e%22%20d=%22M4.572%2022.794c.386-.952.806-1.89%201.165-2.851c.5-1.339%201.148-2.622%201.522-4.01L2%2015.927A13.5%2013.5%200%200%200%204.128%2023.4c.293-.095.346-.363.444-.606%22/%3E%3Cpath%20fill=%22%23d5e238%22%20d=%22m7.259%2015.933l.121-.009a1%201%200%200%200%200-.136c-.14-.273-.3-.537-.417-.82q-1.355-3.25-2.694-6.507A13.4%2013.4%200%200%200%202%2015.927Z%22/%3E%3Cpath%20fill=%22%235a614f%22%20d=%22m17.833%204.582l1.156%204.312c2.5-.661%204.986-1.364%207.442-2.178a4.2%204.2%200%200%200-1.16-1.137l-5.753-.788c-.561-.076-1.118-.14-1.685-.209%22/%3E%3Cpath%20fill=%22%23656945%22%20d=%22M15.935%202.129a.95.95%200%200%201%201.149.767a16%2016%200%200%200%20.749%201.686c.562.069%201.124.133%201.685.209q2.877.39%205.753.788a12.07%2012.07%200%200%200-5.92-3.141a10.7%2010.7%200%200%200-4.068-.358l-.2.034a6%206%200%200%200%20.852.015%22/%3E%3Cpath%20fill=%22%239fb96e%22%20d=%22M12.823%2028.556c-1.11-.992-2.2-2.007-3.3-3.013c-1.194.026-2.38.22-3.577.161a13.45%2013.45%200%200%200%208.16%204.168a8%208%200%200%200-1.283-1.316%22/%3E%3Cpath%20fill=%22%236e897c%22%20d=%22M22.688%2019.8a10.5%2010.5%200%200%201-2.028%201.668c-1.707%201.364-3.439%202.7-5.165%204.037a2%202%200%200%201-.378.186q-.002.07-.013.141q.006.071.015.141c2.139.232%204.218.789%206.326%201.194c.09.017.157.157.235.24a.58.58%200%200%200%20.283-.469c.143-1.278.269-2.559.445-3.832a26%2026%200%200%201%20.437-3.175a1%201%200%200%201-.006-.13h-.028Z%22/%3E%3Cpath%20fill=%22%23899f66%22%20d=%22M15.117%2025.694a1.4%201.4%200%200%201-.146-.694c.1-2.342-.217-4.676-.136-7.016c.039-1.128-.189-2.236-.159-3.359a41%2041%200%200%200-1.912%203.919c-1.114%202.269-2.16%204.573-3.234%206.862l.01.143c1.851.16%203.7.3%205.564.286q.009-.07.013-.141%22/%3E%3Cpath%20fill=%22%23647665%22%20d=%22M16.613%2014.156c-.562.083-1.2-.047-1.642.474l7.084%204.709c.218.144.422.309.633.464h.123c.084-.751.171-1.5.252-2.253q.233-2.184.46-4.367c-2.304.324-4.609.633-6.91.973%22/%3E%3Cpath%20fill=%22%23869048%22%20d=%22M18.952%208.885a11.7%2011.7%200%200%200-2.045-.085a50%2050%200%200%200-5.19-.206a1.38%201.38%200%200%201-.9-.143l-.153.154a1%201%200%200%201%20.016.136a32%2032%200%200%201%202.241%203.1c.609.816%201.174%201.665%201.758%202.5c1.056-1.1%201.879-2.385%202.842-3.558q.722-.879%201.447-1.755l-.018-.148Z%22/%3E%3Cpath%20fill=%22%23727f5f%22%20d=%22M17.523%2010.788c-.963%201.173-1.786%202.46-2.842%203.558l-.016.148h.033l.273.141c.443-.521%201.08-.391%201.642-.474c2.3-.34%204.606-.649%206.91-.97c-1.461-1.446-2.963-2.848-4.553-4.153z%22/%3E%3Cpath%20fill=%22%23a5b14b%22%20d=%22m14.665%2014.494l.016-.148c-.584-.834-1.149-1.683-1.758-2.5a32%2032%200%200%200-2.241-3.1c-.1.186-.213.367-.3.559l-3%206.484a1%201%200%200%201%200%20.136h.031Z%22/%3E%3Cpath%20fill=%22%23a4b558%22%20d=%22M12.764%2018.544a41%2041%200%200%201%201.912-3.919q.01-.069.022-.136h-.033l-7.254%201.438c.185.886.354%201.775.559%202.656c.527%202.272.937%204.572%201.56%206.823c1.07-2.289%202.12-4.593%203.234-6.862m1.934-4.055%22/%3E%3Cpath%20fill=%22%237b916e%22%20d=%22M14.676%2014.625c-.03%201.123.2%202.231.159%203.359c-.081%202.34.237%204.674.136%207.016a1.4%201.4%200%200%200%20.145.694a2%202%200%200%200%20.378-.186c1.726-1.34%203.458-2.673%205.165-4.037a10.5%2010.5%200%200%200%202.029-1.671c-.211-.155-.415-.32-.633-.464q-3.54-2.358-7.084-4.709l-.273-.141z%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">tox</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/sphinx/000000" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Sphinx</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/readthedocs/8ca1af" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Read the Docs</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/pypi/3775a9" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">PyPI</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/poetry/60a5fa" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Poetry</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/setuptools" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Setuptools</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/githubactions" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">GitHub Actions</span>
              </li>
              <!-- Coverage.py (pytest-cov): drawn mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%230f2f22%22/%3E%3Ccircle%20cx=%22120%22%20cy=%22120%22%20r=%2272%22%20fill=%22none%22%20stroke=%22%2324533f%22%20stroke-width=%2222%22/%3E%3Cpath%20d=%22M120%2048a72%2072%200%201%201-68.5%2049.8%22%20fill=%22none%22%20stroke=%22%233fb950%22%20stroke-width=%2222%22%20stroke-linecap=%22round%22/%3E%3Cpath%20d=%22M90%20122l20%2020%2042-44%22%20fill=%22none%22%20stroke=%22%23e6ffed%22%20stroke-width=%2216%22%20stroke-linecap=%22round%22%20stroke-linejoin=%22round%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Coverage.py</span>
              </li>
              <!-- Bandit: drawn mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%231d1d1f%22/%3E%3Cpath%20d=%22M28%20112c0-20%2022-30%2048-30%2018%200%2030%208%2044%208s26-8%2044-8c26%200%2048%2010%2048%2030%200%2030-22%2050-50%2050-20%200-30-14-42-14s-22%2014-42%2014c-28%200-50-20-50-50z%22%20fill=%22%23ffd43b%22/%3E%3Cellipse%20cx=%2280%22%20cy=%22118%22%20rx=%2222%22%20ry=%2215%22%20fill=%22%231d1d1f%22/%3E%3Cellipse%20cx=%22160%22%20cy=%22118%22%20rx=%2222%22%20ry=%2215%22%20fill=%22%231d1d1f%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Bandit</span>
              </li>
              <!-- Safety CLI: pyup.io mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%220.87em%22%20height=%221em%22%20viewBox=%220%200%20256%20296%22%3E%3Cpath%20fill=%22%234f859a%22%20d=%22M91.265%20126.16v.007l.33.304l36.633%2021.266l36.782-21.64l.238-.268v-.005l-37.195-20.605zm113.488-23.258l.503-.014L255.67%2073.63l.33-.469l-51.247-29.328zM128.157%200L0%2074.038l.425.744l50.71%2028.965l.68-.113l76.443-43.791l36.966%2022.094V21.212z%22/%3E%3Cpath%20fill=%22%232e6371%22%20d=%22m0%20220.735l51.81%2030.389V103.637l.005-.003L0%2074.039zm91.649%2053.756l36.608%2021.472l.486-1.21v-59.355l-.486-1.062l-36.608-19.094zm-.384-148.324v42.882l36.976%2021.067l.016-.009l.148-.338l-.011-42.233l-.137-.24z%22/%3E%3Cpath%20fill=%22%231bafce%22%20d=%22M204.753%20102.902v89.008l-76.495%2042.425v61.628L256%20220.734V73.161zm-39.505%2022.927l-36.991%2021.467v42.81l36.99-21.168z%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Safety</span>
              </li>
              <!-- Twine: drawn mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%230d2b45%22/%3E%3Cpath%20d=%22M120%20112%20196%20146%20120%20182%2044%20146z%22%20fill=%22%233775a9%22/%3E%3Cpath%20d=%22M44%20146v22l76%2036v-22z%22%20fill=%22%232a5b85%22/%3E%3Cpath%20d=%22M196%20146v22l-76%2036v-22z%22%20fill=%22%231f4466%22/%3E%3Cpath%20d=%22M120%2034%20160%2076h-24v36h-32V76H80z%22%20fill=%22%23ffd43b%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Twine</span>
              </li>
              <!-- bump2version: drawn mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%232b1a46%22/%3E%3Cpath%20d=%22M42%20132V70a14%2014%200%200%201%2014-14h62l80%2080-76%2076z%22%20fill=%22%23a371f7%22%20transform=%22rotate%280%29%22/%3E%3Ccircle%20cx=%2280%22%20cy=%2294%22%20r=%2214%22%20fill=%22%232b1a46%22/%3E%3Cpath%20d=%22M112%20154l26-26%2026%2026M112%20184l26-26%2026%2026%22%20fill=%22none%22%20stroke=%22%23f3eaff%22%20stroke-width=%2213%22%20stroke-linecap=%22round%22%20stroke-linejoin=%22round%22%20transform=%22translate%28-6%20-30%29%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">bump2version</span>
              </li>
              <!-- Cookiecutter: official mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221em%22%20height=%221em%22%20viewBox=%220%200%2024%2024%22%3E%3Cpath%20fill=%22%23d4aa00%22%20d=%22M12.806%200a12%2012%200%200%200-4.512.885A12%2012%200%200%200%20.858%2012.978a12%2012%200%200%200%209.303%2010.724a12%2012%200%200%200%2013.021-5.656L12.817%2012l9.244-7.65A12%2012%200%200%200%2012.806%200M9.218%202.143c.34-.003.701.123%201.193.378c.847.437%201.013%201.027.36%201.277c-.487.187-2.457.177-2.932-.015c-.526-.212-.38-.781.32-1.24c.402-.263.72-.396%201.059-.4m4.077%204.052h.022a1.29%201.29%200%200%201%201.292%201.291a1.29%201.29%200%200%201-1.292%201.292a1.29%201.29%200%200%201-1.292-1.292a1.29%201.29%200%200%201%201.27-1.291m-6.259%203.8c1.033%200%201.788.434%201.788%201.028c0%20.694-1.961%202.384-2.766%202.384c-.365%200-.727-.166-.804-.368c-.078-.203.117-.97.434-1.706c.505-1.176.67-1.338%201.348-1.338m8.637%209.187c.372%200%201.362%202.316%201.186%202.775c-.201.524-1.046.467-1.564-.105c-.676-.747-.404-2.67.378-2.67%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Cookiecutter</span>
              </li>
              <!-- Furo (Sphinx theme): drawn mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%230e1f4d%22/%3E%3Crect%20x=%2240%22%20y=%2248%22%20width=%22160%22%20height=%22144%22%20rx=%2216%22%20fill=%22%23f5f7ff%22/%3E%3Crect%20x=%2240%22%20y=%2248%22%20width=%2252%22%20height=%22144%22%20rx=%2216%22%20fill=%22%232962ff%22/%3E%3Crect%20x=%2276%22%20y=%2248%22%20width=%2216%22%20height=%22144%22%20fill=%22%232962ff%22/%3E%3Cg%20fill=%22%232962ff%22%3E%3Crect%20x=%22108%22%20y=%2272%22%20width=%2272%22%20height=%2212%22%20rx=%226%22/%3E%3C/g%3E%3Cg%20fill=%22%239fb3e6%22%3E%3Crect%20x=%22108%22%20y=%22100%22%20width=%2276%22%20height=%229%22%20rx=%224.5%22/%3E%3Crect%20x=%22108%22%20y=%22122%22%20width=%2262%22%20height=%229%22%20rx=%224.5%22/%3E%3Crect%20x=%22108%22%20y=%22144%22%20width=%2270%22%20height=%229%22%20rx=%224.5%22/%3E%3Crect%20x=%22108%22%20y=%22166%22%20width=%2248%22%20height=%229%22%20rx=%224.5%22/%3E%3C/g%3E%3Cg%20fill=%22%23cfe0ff%22%3E%3Crect%20x=%2254%22%20y=%2270%22%20width=%2224%22%20height=%228%22%20rx=%224%22/%3E%3Crect%20x=%2254%22%20y=%2290%22%20width=%2224%22%20height=%228%22%20rx=%224%22/%3E%3Crect%20x=%2254%22%20y=%22110%22%20width=%2224%22%20height=%228%22%20rx=%224%22/%3E%3C/g%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Furo</span>
              </li>
            </ul>
          </div>

          <!-- ── Databases ──────────────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Databases</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/mysql/4479a1" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">MySQL</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/sqlite/003b57" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">SQLite</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/postgresql/336791" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">PostgreSQL</span>
              </li>
            </ul>
          </div>

          <!-- ── Dev Tools & IDEs ───────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Dev Tools &amp; IDEs</h3>
            <ul class="stack-group__items">
              <li class="stack-badge stack-badge--text">
                <span class="stack-badge__mark" style="background: #ffffff00" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 59.242 47.271">
                    <path fill="#0072c6" d="M32.368 0 14.9 15.145 0 41.895h13.437zm2.323 3.543-7.454 21.008 14.291 17.956L13.8 47.271h45.442z"></path>
                  </svg></span>
                <span class="stack-badge__name">VS Code</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/jupyter/f37626" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Jupyter</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/googlecolab" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Colab</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/rstudioide" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">RStudio</span>
              </li>
              <li class="stack-badge">
                <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 24 24" width="18" height="18" aria-hidden="true">
                  <!-- Background rounded square -->
                  <rect x="3" y="3" width="18" height="18" rx="4" fill="#005eb8"></rect>
                  <!-- Stylized "bar chart" / stats motif -->
                  <rect x="6" y="10" width="2.6" height="6" fill="#ffffff" rx="0.6"></rect>
                  <rect x="9.7" y="7" width="2.6" height="9" fill="#ffffff" rx="0.6"></rect>
                  <rect x="13.4" y="12" width="2.6" height="4" fill="#ffffff" rx="0.6"></rect>
                  <rect x="17.1" y="9" width="2.6" height="7" fill="#ffffff" rx="0.6"></rect>
                </svg>
                <span class="stack-badge__name">SPSS</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/jetbrains" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">DataSpell</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/knime/fdd700" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">KNIME</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/git/f05032" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Git</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/github/181717" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">GitHub</span>
              </li>
            </ul>
          </div>

          <!-- ── AI & Automation ────────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">AI &amp; Automation</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/huggingface/ffd21e" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Hugging Face</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/n8n/ea4b71" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">n8n</span>
              </li>

              <!-- Google AI Studio: official mark (svg-logos) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%220.97em%22%20height=%221em%22%20viewBox=%220%200%20256%20266%22%3E%3Cpath%20d=%22M107.336%2027.398a86.6%2086.6%200%200%200-9.931%2018.266H54.796c-20.175%200-36.53%2016.355-36.53%2036.53v127.858c0%2020.175%2016.355%2036.53%2036.53%2036.53h127.858c20.175%200%2036.53-16.355%2036.53-36.53v-55.998a87%2087%200%200%200%2018.266-13.157v69.155c0%2030.263-24.533%2054.796-54.796%2054.796H54.796C24.533%20264.848%200%20240.315%200%20210.052V82.194c0-30.263%2024.533-54.796%2054.796-54.796z%22/%3E%3Cpath%20d=%22M240.874%2061.238c-10.554-4.543-19.788-10.776-27.707-18.69c-7.915-7.915-14.148-17.153-18.69-27.708a82%2082%200%200%201-4.221-12.465A3.135%203.135%200%200%200%20187.219%200a3.134%203.134%200%200%200-3.036%202.375a82%2082%200%200%201-4.22%2012.465q-6.817%2015.834-18.692%2027.708c-7.914%207.914-17.152%2014.147-27.707%2018.69a82%2082%200%200%201-12.465%204.22a3.135%203.135%200%200%200-2.375%203.037c0%201.436.981%202.686%202.375%203.037a82%2082%200%200%201%2012.465%204.22c10.555%204.543%2019.79%2010.776%2027.707%2018.69q11.878%2011.874%2018.692%2027.708a82%2082%200%200%201%204.22%2012.465a3.134%203.134%200%200%200%203.036%202.375a3.135%203.135%200%200%200%203.037-2.375a82%2082%200%200%201%204.22-12.465c4.543-10.555%2010.776-19.79%2018.69-27.707c7.915-7.915%2017.154-14.148%2027.708-18.691a82%2082%200%200%201%2012.466-4.22a3.135%203.135%200%200%200%202.374-3.037a3.135%203.135%200%200%200-2.374-3.037a82%2082%200%200%201-12.466-4.22%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Google AI Studio</span>
              </li>
              <!-- ComfyUI: no SimpleIcons entry -->
              <li class="stack-badge stack-badge--text">
                <span class="stack-badge__mark" style="background: #222" aria-hidden="true">
                  <svg width="84" height="84" viewbox="0 0 84 84" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="84" height="84" fill="#172DD7" style="
                          fill: #172dd7;
                          fill: color(display-p3 0.0902 0.1765 0.8431);
                          fill-opacity: 1;
                        "></rect>
                    <path d="M28.5899 69.2727C27.3242 69.2727 26.303 68.8023 25.637 67.9128C24.9524 66.9989 24.774 65.723 25.1471 64.4133L26.6455 59.1518C26.765 58.7329 26.6818 58.2821 26.4212 57.9336C26.1606 57.5858 25.7529 57.381 25.3198 57.381H21.0116C19.7453 57.381 18.724 56.9112 18.0583 56.0218C17.3738 55.1072 17.1953 53.8314 17.5687 52.5216L22.7163 34.5286L23.2847 32.5517C24.0487 29.869 26.8349 27.6888 29.4966 27.6888H34.6517C35.2668 27.6888 35.8079 27.2787 35.9773 26.6835L37.6821 20.6987C38.4453 18.0187 41.2316 15.8385 43.8933 15.8385L54.9181 15.8189L62.9891 15.8182C64.2551 15.8182 65.2763 16.288 65.942 17.1774C66.6265 18.0913 66.805 19.3672 66.4319 20.6769L64.124 28.7803C63.3611 31.4595 60.5748 33.6391 57.9131 33.6391L46.8637 33.6601H41.7104C41.0959 33.6601 40.5555 34.0695 40.3851 34.6641L36.0883 49.6722C35.9681 50.0919 36.0513 50.5441 36.3126 50.8925C36.5732 51.2403 36.9809 51.445 37.4136 51.445L44.7152 51.4308H52.7622C54.0282 51.4308 55.0494 51.9006 55.7151 52.7901C56.3996 53.7046 56.5781 54.9805 56.2047 56.2902L53.8969 64.3923C53.1339 67.0722 50.3476 69.2517 47.686 69.2517L36.6369 69.2727H28.5899Z" fill="#F0FF41" style="
                          fill: #f0ff41;
                          fill: color(display-p3 0.9412 1 0.2549);
                          fill-opacity: 1;
                        "></path>
                  </svg>
                </span>
                <span class="stack-badge__name">ComfyUI</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/modelcontextprotocol/7c3aed" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">MCP</span>
              </li>

              <!-- Grok Build: Grok mark (svg-logos) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221.05em%22%20height=%221em%22%20viewBox=%220%200%20256%20246%22%3E%3Cpath%20d=%22M63.83%2056.843c27.469-27.48%2067.635-34.865%20101.712-21.87l2.314.917c7.645%202.844%2014.309%206.89%2019.507%2010.651l-28.857%2013.342c-26.869-11.286-57.649-3.609-76.435%2015.2c-25.405%2025.414-30.539%2069.484-.764%2097.96L0%20245.764c4.296-5.923%209.457-11.573%2014.75-17.178l5.815-6.13l2.608-2.774c15.53-16.655%2028.81-33.77%2020.496-56.709l-.766-1.98c-14.592-35.497-6.094-77.096%2020.928-104.15m156.956-21.587L256%200l-10.128%2014.069c-21.094%2029.716-30.456%2048.424-21.11%2088.659l-.065-.065c7.23%2030.728-.503%2064.803-25.472%2089.802c-31.478%2031.538-81.852%2038.558-123.336%2010.17l28.923-13.407c26.476%2010.41%2055.442%205.839%2076.26-15.003c20.818-20.844%2025.493-51.2%2015.03-76.462c-1.989-4.79-7.952-5.992-12.125-2.909L98.87%20157.755L220.786%2035.147z%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Grok Build</span>
              </li>
              <!-- Grok Bot: drawn mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20240%20240%22%3E%3Crect%20width=%22240%22%20height=%22240%22%20rx=%2244%22%20fill=%22%230a0a0a%22/%3E%3Cpath%20d=%22M120%2030v26%22%20stroke=%22%23fff%22%20stroke-width=%2212%22%20stroke-linecap=%22round%22/%3E%3Ccircle%20cx=%22120%22%20cy=%2230%22%20r=%2211%22%20fill=%22%23fff%22/%3E%3Crect%20x=%2242%22%20y=%2264%22%20width=%22156%22%20height=%22128%22%20rx=%2234%22%20fill=%22%23fff%22/%3E%3Crect%20x=%2226%22%20y=%22108%22%20width=%2216%22%20height=%2240%22%20rx=%228%22%20fill=%22%23fff%22/%3E%3Crect%20x=%22198%22%20y=%22108%22%20width=%2216%22%20height=%2240%22%20rx=%228%22%20fill=%22%23fff%22/%3E%3Ccircle%20cx=%22120%22%20cy=%22128%22%20r=%2238%22%20fill=%22none%22%20stroke=%22%230a0a0a%22%20stroke-width=%2212%22/%3E%3Cpath%20d=%22M82%20170%20160%2086%22%20stroke=%22%230a0a0a%22%20stroke-width=%2212%22%20stroke-linecap=%22round%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Grok Bot</span>
              </li>
            </ul>
          </div>

          <!-- ── Web3 & On-Chain ───────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Web3 &amp; On-Chain</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/solana/9945ff" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Solana</span>
              </li>
              <li class="stack-badge">
                <svg width="18" height="18" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                  <path d="M12 2L3.5 17.5L6.5 19L12 9L17.5 19L20.5 17.5L12 2Z" fill="#00FFA7"></path>
                  <path d="M12 9L6.5 19L9.5 20.5L12 16L14.5 20.5L17.5 19L12 9Z" fill="#09C385"></path>
                  <path d="M12 16L9.5 20.5L12 22L14.5 20.5L12 16Z" fill="#004182"></path>
                </svg>
                <span class="stack-badge__name">NansenAI</span>
              </li>

              <li class="stack-badge">
                <svg width="18" height="18" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                  <rect width="24" height="24" rx="6" fill="#1e293b"></rect>
                  <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z" fill="#0c4a6e"></path>
                  <path d="M7 19V14C7 12.8 7.4 11.5 8.2 10.7L9 7.8V4.5C9 3.8 9.6 3.2 10.3 3.2C11 3.2 11.6 3.8 11.6 4.5V6.1L12 6.5C13.2 6.5 14.4 7.3 14.8 8.5C15.2 9.7 14.4 11 13.2 11.4H11.6V14C11.6 15.6 10.4 17.9 9.1 19.1L8.7 19.5H7Z" fill="#FFFFFF"></path>
                  <path d="M11.2 6.9H14.4L14 8.1H11.6L11.2 6.9Z" fill="#0f172a"></path>
                </svg>
                <span class="stack-badge__name">DefiLlama</span>
              </li>

              <li class="stack-badge">
                <svg width="18" height="18" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                  <path d="M12 2C7.58 2 4 5.58 4 10C4 12.3 5 14.3 6.6 15.8C5.5 16.9 4 18.2 2 18.5C4.5 19 6.5 18 8 16.8C9.2 17.6 10.6 18 12 18C13.4 18 14.8 17.6 16 16.8C17.5 18 19.5 19 22 18.5C20 18.2 18.5 16.9 17.4 15.8C19 14.3 20 12.3 20 10C20 5.58 16.42 2 12 2Z" fill="#8CFA32"></path>
                  <path d="M9.5 17.5C10.3 19.5 11.2 21.5 12 21.5C12.8 21.5 13.7 19.5 14.5 17.5" stroke="#8CFA32" stroke-width="2" stroke-linecap="round"></path>
                  <circle cx="9.5" cy="10" r="1.5" fill="#00371F"></circle>
                  <circle cx="14.5" cy="10" r="1.5" fill="#00371F"></circle>
                </svg>
                <span class="stack-badge__name">Symbiosis</span>
              </li>

              <li class="stack-badge">
                <svg width="18" height="18" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                  <rect x="5" y="2" width="14" height="20" rx="7" transform="rotate(-30 12 12)" fill="#15161B"></rect>
                  <path d="M16.5 5.5 C18.5 7.5 18.5 10.5 16.5 12.5 L7.5 7.5 C9.5 5.5 12.5 5.5 14.5 5.5 Z" fill="#5FCB87"></path>
                  <path d="M16.5 12.5 L7.5 7.5 C5.5 9.5 5.5 12.5 7.5 14.5 C9.5 16.5 12.5 16.5 14.5 14.5 Z" fill="#FFFFFF"></path>
                  <line x1="7.5" y1="7.5" x2="16.5" y2="12.5" stroke="#15161B" stroke-width="1"></line>
                </svg>
                <span class="stack-badge__name">Pump.fun</span>
              </li>

              <li class="stack-badge">
                <svg width="18" height="18" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                  <path d="M4 17L9 12L13 15L19 7.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M15 7.5H19V11.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M7 16C8.5 18.5 12.5 19.5 15.5 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                </svg>
                <span class="stack-badge__name">StonkFun</span>
              </li>
            </ul>
          </div>

          <!-- ── Platforms & Infra ──────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Platforms &amp; Infra</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/cpanel/ff6c2c" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">cPanel</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/namecheap/de3723" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Namecheap</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/cloudflare/f38020" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Cloudflare</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/azure/azure-original.svg" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Azure</span>
              </li>
            </ul>
          </div>

          <!-- ── Web & Commerce ─────────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Web &amp; Commerce</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/shopify/96bf48" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Shopify</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/squarespace/000000" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Squarespace</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/woo" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">WooCommerce</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/framer" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Framer</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/wordpress" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">WordPress</span>
              </li>
            </ul>
          </div>

          <!-- ── Design & Creative ──────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Design &amp; Creative</h3>
            <ul class="stack-group__items">
              <!-- Adobe Illustrator -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%20240%20234%22%3E%3Crect%20width%3D%22240%22%20height%3D%22234%22%20rx%3D%2242%22%20fill%3D%22%23330000%22/%3E%3Ctext%20x%3D%2252%22%20y%3D%22164%22%20font-size%3D%22104%22%20font-family%3D%22Arial%2C%20sans-serif%22%20fill%3D%22%23FF9A00%22%3EAi%3C/text%3E%3C/svg%3E" alt="Adobe Illustrator" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Illustrator</span>
              </li>

              <!-- Adobe Photoshop -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%20240%20234%22%3E%3Crect%20width%3D%22240%22%20height%3D%22234%22%20rx%3D%2242%22%20fill%3D%22%23001E36%22/%3E%3Ctext%20x%3D%2252%22%20y%3D%22164%22%20font-size%3D%22104%22%20font-family%3D%22Arial%2C%20sans-serif%22%20fill%3D%22%2331A8FF%22%3EPs%3C/text%3E%3C/svg%3E" alt="Adobe Photoshop" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Photoshop</span>
              </li>

              <!-- Adobe Premiere Pro — Pr, purple on dark navy -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%20240%20234%22%3E%3Crect%20width%3D%22240%22%20height%3D%22234%22%20rx%3D%2242%22%20fill%3D%22%2300005B%22/%3E%3Ctext%20x%3D%2252%22%20y%3D%22164%22%20font-size%3D%22104%22%20font-family%3D%22Arial%2C%20sans-serif%22%20fill%3D%22%239999FF%22%3EPr%3C/text%3E%3C/svg%3E" alt="Adobe Premiere Pro" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Premiere Pro</span>
              </li>

              <!-- Adobe After Effects -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%20240%20234%22%3E%3Crect%20width%3D%22240%22%20height%3D%22234%22%20rx%3D%2242%22%20fill%3D%22%2300005B%22/%3E%3Ctext%20x%3D%2252%22%20y%3D%22164%22%20font-size%3D%22104%22%20font-family%3D%22Arial%2C%20sans-serif%22%20fill%3D%22%239999FF%22%3EAe%3C/text%3E%3C/svg%3E" alt="Adobe After Effects" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">After Effects</span>
              </li>

              <!-- Adobe Audition -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%20240%20234%22%3E%3Crect%20width%3D%22240%22%20height%3D%22234%22%20rx%3D%2242%22%20fill%3D%22%2300005B%22/%3E%3Ctext%20x%3D%2252%22%20y%3D%22164%22%20font-size%3D%22104%22%20font-family%3D%22Arial%2C%20sans-serif%22%20fill%3D%22%239999FF%22%3EAu%3C/text%3E%3C/svg%3E" alt="Adobe Audition" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Audition</span>
              </li>

              <!-- Adobe Dreamweaver -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%20240%20234%22%3E%3Crect%20width%3D%22240%22%20height%3D%22234%22%20rx%3D%2242%22%20fill%3D%22%23470137%22/%3E%3Ctext%20x%3D%2252%22%20y%3D%22164%22%20font-size%3D%22104%22%20font-family%3D%22Arial%2C%20sans-serif%22%20fill%3D%22%23FF61F6%22%3EDw%3C/text%3E%3C/svg%3E" alt="Adobe Dreamweaver" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Dreamweaver</span>
              </li>

              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/davinciresolve" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">DaVinci Resolve</span>
              </li>

              <!-- Affinity: official mark (simple-icons) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221em%22%20height=%221em%22%20viewBox=%220%200%2024%2024%22%3E%3Cpath%20fill=%22currentColor%22%20d=%22M9.368%201.08h3.778l.318.55h1.082L24%2018.004v.001l-2.036%203.47H13.69l.84%201.445h-.365l-.84-1.446H3.057l-.526-.923h-.652L0%2017.298l.002-.001l2.41-4.176l2.23-1.288l3.69-6.39l-.742-1.285zm2.224%205.652L5.066%2018.008h6.25l-.723-1.246l6.808.006z%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Affinity Studio</span>
              </li>
              <!-- CapCut: official mark (selfh.st icons) -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221em%22%20height=%221em%22%20viewBox=%220%200%20512%20512%22%3E%3Cpath%20d=%22M512%20138.4V58.5l-96%2050.4v-3c0-31.8-22.8-51-55.8-51H55.8C21%2054.9%200%2074.1%200%20106v80.4L134.4%20256L0%20326.2v80.4C0%20437.8%2021%20457%2055.8%20457h304.3c33%200%2055.8-19.2%2055.8-50.4v-4.2l96%2051v-81L288.7%20256zM211.3%20295.6l165.1%2086.5H45.6zM375.2%20130l-163.9%2085.8L45.6%20130z%22/%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">CapCut</span>
              </li>
              <!-- Canva: official mark -->
              <li class="stack-badge">
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221em%22%20height=%221em%22%20viewBox=%220%200%2080%2080%22%3E%3Cg%20fill=%22none%22%3E%3Cg%20clip-path=%22url%28%23SVGFqrTtczy%29%22%3E%3Cpath%20fill=%22%237d2ae7%22%20d=%22M40%2080c22.091%200%2040-17.909%2040-40S62.091%200%2040%200S0%2017.909%200%2040s17.909%2040%2040%2040%22/%3E%3Cpath%20fill=%22url%28%23SVGd8hhpebI%29%22%20d=%22M40%2080c22.091%200%2040-17.909%2040-40S62.091%200%2040%200S0%2017.909%200%2040s17.909%2040%2040%2040%22/%3E%3Cpath%20fill=%22url%28%23SVGXjE8Ac6X%29%22%20d=%22M40%2080c22.091%200%2040-17.909%2040-40S62.091%200%2040%200S0%2017.909%200%2040s17.909%2040%2040%2040%22/%3E%3Cpath%20fill=%22url%28%23SVG1MVRi0Vl%29%22%20d=%22M40%2080c22.091%200%2040-17.909%2040-40S62.091%200%2040%200S0%2017.909%200%2040s17.909%2040%2040%2040%22/%3E%3Cpath%20fill=%22url%28%23SVGlcMqmcyN%29%22%20d=%22M40%2080c22.091%200%2040-17.909%2040-40S62.091%200%2040%200S0%2017.909%200%2040s17.909%2040%2040%2040%22/%3E%3Cpath%20fill=%22%23fff%22%20d=%22M57.27%2048.205c-.331%200-.622.279-.924.888c-3.414%206.922-9.31%2011.82-16.133%2011.82c-7.89%200-12.776-7.122-12.776-16.96c0-16.668%209.286-26.304%2017.443-26.304c3.811%200%206.139%202.395%206.139%206.207c0%204.524-2.57%206.919-2.57%208.514c0%20.716.445%201.15%201.328%201.15c3.55%200%207.715-4.078%207.715-9.84c0-5.585-4.862-9.691-13.018-9.691c-13.48%200-25.46%2012.497-25.46%2029.788c0%2013.384%207.643%2022.23%2019.436%2022.23c12.517%200%2019.754-12.454%2019.754-16.497c0-.895-.457-1.305-.935-1.305%22/%3E%3C/g%3E%3Cdefs%3E%3CradialGradient%20id=%22SVGd8hhpebI%22%20cx=%220%22%20cy=%220%22%20r=%221%22%20gradientTransform=%22rotate%28-49.416%2084.778%2018.66%29scale%2861.8733%29%22%20gradientUnits=%22userSpaceOnUse%22%3E%3Cstop%20stop-color=%22%236420ff%22/%3E%3Cstop%20offset=%221%22%20stop-color=%22%236420ff%22%20stop-opacity=%220%22/%3E%3C/radialGradient%3E%3CradialGradient%20id=%22SVGXjE8Ac6X%22%20cx=%220%22%20cy=%220%22%20r=%221%22%20gradientTransform=%22rotate%2854.703%201.799%2025.019%29scale%2869.7735%29%22%20gradientUnits=%22userSpaceOnUse%22%3E%3Cstop%20stop-color=%22%2300c4cc%22/%3E%3Cstop%20offset=%221%22%20stop-color=%22%2300c4cc%22%20stop-opacity=%220%22/%3E%3C/radialGradient%3E%3CradialGradient%20id=%22SVG1MVRi0Vl%22%20cx=%220%22%20cy=%220%22%20r=%221%22%20gradientTransform=%22rotate%28-45.195%2092.905%2016.89%29scale%2861.1242%2028.1118%29%22%20gradientUnits=%22userSpaceOnUse%22%3E%3Cstop%20stop-color=%22%236420ff%22/%3E%3Cstop%20offset=%221%22%20stop-color=%22%236420ff%22%20stop-opacity=%220%22/%3E%3C/radialGradient%3E%3CradialGradient%20id=%22SVGlcMqmcyN%22%20cx=%220%22%20cy=%220%22%20r=%221%22%20gradientTransform=%22rotate%2866.52%208.14%2030.33%29scale%2862.9836%20105.512%29%22%20gradientUnits=%22userSpaceOnUse%22%3E%3Cstop%20stop-color=%22%2300c4cc%22%20stop-opacity=%22.726%22/%3E%3Cstop%20offset=%220%22%20stop-color=%22%2300c4cc%22/%3E%3Cstop%20offset=%221%22%20stop-color=%22%2300c4cc%22%20stop-opacity=%220%22/%3E%3C/radialGradient%3E%3CclipPath%20id=%22SVGFqrTtczy%22%3E%3Cpath%20fill=%22%23fff%22%20d=%22M0%200h80v80H0z%22/%3E%3C/clipPath%3E%3C/defs%3E%3C/g%3E%3C/svg%3E" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Canva</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/picsart" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Picsart</span>
              </li>
            </ul>
          </div>

          <!-- ── Marketing & Growth ─────────────────────────────────── -->
          <div class="stack-group">
            <h3 class="stack-group__label">Marketing &amp; Growth</h3>
            <ul class="stack-group__items">
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/googleanalytics/e37400" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Google Analytics</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/meta/0081fb" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Meta Ads</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/tiktok/000000" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">TikTok Ads</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/snapchat" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Snapchat Ads</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/x/000000" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">X Ads</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/youtube/ff0000" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">YouTube Studio</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/mailchimp/000000" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Mailchimp</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/buffer/000000" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Buffer</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/telegram" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Telegram</span>
              </li>
              <li class="stack-badge">
                <img src="https://cdn.simpleicons.org/discord" alt="" width="18" height="18" loading="lazy">
                <span class="stack-badge__name">Discord</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- == Languages ======================================== -->
        <div class="section-label" style="padding-bottom: 1em">
          <h2 class="section-label__text">Languages</h2>
          <span class="section-label__line" aria-hidden="true"></span>
        </div>

        <div class="stack-group">
          <ul class="stack-group__items">
            <li class="stack-badge stack-badge--lang">
              <span class="stack-badge__flag" aria-hidden="true">🇺🇸</span>
              <span class="stack-badge__name">English</span>
              <span class="stack-badge__cefr">C2</span>
            </li>
            <li class="stack-badge stack-badge--lang">
              <span class="stack-badge__flag" aria-hidden="true">🇧🇬</span>
              <span class="stack-badge__name">Bulgarian</span>
              <span class="stack-badge__cefr">C2</span>
            </li>
            <li class="stack-badge stack-badge--lang">
              <span class="stack-badge__flag" aria-hidden="true">🇳🇱</span>
              <span class="stack-badge__name">Dutch</span>
              <span class="stack-badge__cefr">C1</span>
            </li>
            <li class="stack-badge stack-badge--lang">
              <span class="stack-badge__flag" aria-hidden="true">🇷🇺</span>
              <span class="stack-badge__name">Russian</span>
              <span class="stack-badge__cefr">B1</span>
            </li>
            <li class="stack-badge stack-badge--lang">
              <span class="stack-badge__flag" aria-hidden="true">🇮🇱</span>
              <span class="stack-badge__name">Hebrew</span>
              <span class="stack-badge__cefr">A1</span>
            </li>
          </ul>
        </div>
      </section>

      <!-- == Education (Degrees + Certificates) ============== -->
      <section class="fade-in" id="education" data-nav="Education" aria-label="Education">
        <!-- == Academic Degrees ================================= -->
        <div class="section-label" style="padding-bottom: 1em">
          <h2 class="section-label__text">Academic Degrees</h2>
          <span class="section-label__line" aria-hidden="true"></span>
        </div>

        <div class="degree-grid">
          <a href="/education/masters" data-gd-link="masters" class="degree-card">
            <div class="degree-card__header">
              <div class="degree-card__icon">
                <img src="https://www.rug.nl/about-ug/practical-matters/huisstijl/logobank-new/corporatelogo/corporatelogorood/rugr_logoenv_rood_rgb.png" alt="University of Groningen" width="28" height="28" loading="lazy">
              </div>
              <div>
                <h3 class="degree-card__title">
                  MSc Marketing Analytics &amp; Data Science
                </h3>
                <p class="degree-card__sub">
                  University of Groningen · 🇳🇱 Groningen, NL
                </p>
              </div>
            </div>

            <p class="degree-card__desc">
              Data science, machine learning, and marketing analytics — from
              causal inference to churn modeling.
            </p>

            <p class="screenreader-only">Areas of Study:</p>
            <ul class="degree-card__chips">
              <li class="degree-card__chip">Machine Learning</li>
              <li class="degree-card__chip">Statistical Learning</li>
              <li class="degree-card__chip">Text Mining</li>
              <li class="degree-card__chip">Time-Series Analysis</li>
              <li class="degree-card__chip">Market Modelling</li>
              <li class="degree-card__chip">Data Engineering</li>
            </ul>

            <p class="screenreader-only">Grade:</p>
            <div class="degree-card__meta">
              <p class="credential-pill credential-pill--gpa">GPA 8 / 10</p>
            </div>

            <span class="degree-card__cta">
              See the full MSc breakdown
              <svg viewbox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
              </svg>
            </span>
          </a>

          <a href="/education/bachelors" data-gd-link="bachelors" class="degree-card">
            <div class="degree-card__header">
              <div class="degree-card__icon">
                <img src="https://upload.wikimedia.org/wikipedia/commons/a/ac/Hampshire_College_logo.svg" alt="Hampshire College" width="28" height="28" loading="lazy">
              </div>
              <div>
                <h3 class="degree-card__title">
                  BA Marketing &amp; Business
                </h3>
                <p class="degree-card__sub">
                  Hampshire College · 🇺🇸 Amherst, MA
                </p>
              </div>
            </div>

            <p class="degree-card__desc">
              A self-directed curriculum blending business theory with
              hands-on entrepreneurial practice, including graduate-level
              coursework at UMass Amherst's Isenberg School of Management.
            </p>

            <p class="screenreader-only">Areas of Study:</p>
            <ul class="degree-card__chips">
              <li class="degree-card__chip">
                Leading Growth in New Ventures
              </li>
              <li class="degree-card__chip">
                Streetwear &amp; Internet Culture
              </li>
              <li class="degree-card__chip">Text Mining &amp; Analytics</li>
              <li class="degree-card__chip">
                Negotiation Theory &amp; Practice
              </li>
            </ul>

            <p class="screenreader-only">Grade:</p>
            <div class="degree-card__meta">
              <p class="credential-pill credential-pill--gpa">
                GPA 3.81 / 4.0
              </p>
            </div>

            <span class="degree-card__cta">
              See the full BA breakdown
              <svg viewbox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
              </svg>
            </span>
          </a>
        </div>

        <!-- == Certifications =================================== -->
        <div class="section-label" style="padding-bottom: 1em">
          <h2 class="section-label__text">Certifications</h2>
          <span class="section-label__line" aria-hidden="true"></span>
        </div>

        <div class="stack-group stack-group--credentials" id="certifications" data-nav="Certifications" aria-label="Certifications">
          <ul class="stack-group__items stack-group__items--credentials">
            <!-- == DataCamp ======================================= -->
            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://cdn.simpleicons.org/datacamp/03ef62" alt="DataCamp" width="20" height="20" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Professional Data Scientist
                </h3>

                <p class="screenreader-only">Issuer:</p>
                <p class="credential-card__sub">DataCamp</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  DataCamp's most advanced career track — covers the full data
                  science pipeline from data wrangling and statistical
                  analysis to machine learning and communicating insights to
                  business stakeholders. <br><br><a href="https://www.datacamp.com/completed/statement-of-accomplishment/track/61c10c7c89eda0525178ea565d88fce131b33597" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">
                    Python
                  </li>
                  <li class="credential-pill credential-pill--score">R</li>
                  <li class="credential-pill credential-pill--gpa">SQL</li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://cdn.simpleicons.org/datacamp/03ef62" alt="DataCamp" width="20" height="20" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Associate Data Scientist
                </h3>

                <p class="screenreader-only">Issuer:</p>
                <p class="credential-card__sub">DataCamp</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  A structured track covering Python, statistical techniques,
                  and machine learning fundamentals — built around real-world
                  datasets and hands-on projects across the full analytical
                  workflow.
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">
                    Python
                  </li>
                  <li class="credential-pill credential-pill--score">R</li>
                  <li class="credential-pill credential-pill--gpa">SQL</li>
                </ul>
              </div>
            </li>

            <!-- == Google ============================================= -->

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://cdn.simpleicons.org/googleanalytics/E37400" alt="Google Analytics" width="20" height="20" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Google Analytics for Beginners
                </h3>

                <p class="screenreader-only">Issuer:</p>
                <p class="credential-card__sub">Google Skillshop</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Covers setting up an analytics account, reading core reports
                  on traffic and user behaviour, and using the data to judge
                  how a website or campaign is performing.
                  <br><br><a href="https://georgedreemer.com/public_img/education/certifications/google/Google%20Analytics%20for%20Beginners.pdf" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">
                    Web Analytics
                  </li>
                  <li class="credential-pill credential-pill--score">
                    Reporting
                  </li>
                </ul>
              </div>
            </li>

            <!-- == Language ========================================== -->

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/toefl.svg" alt="TOEFL Official Logo" width="35" height="35" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">TOEFL iBT</h3>

                <p class="screenreader-only">Issuer:</p>
                <p class="credential-card__sub">
                  Educational Testing Service
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  A standardised, internationally recognised test of academic
                  English. It measures reading, listening, speaking, and
                  writing at university level.
                </p>

                <p class="screenreader-only">Score and Language level:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--score">
                    106 / 120
                  </li>
                  <li class="credential-pill credential-pill--cert">C2</li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/cambridgeassesmentenglish.svg" alt="Cambridge Assessment English Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">C1 Advanced (CAE)</h3>

                <p class="screenreader-only">Issuer:</p>
                <p class="credential-card__sub">
                  Cambridge Assessment English
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Cambridge's advanced-level exam, showing the English needed
                  for demanding academic study and professional work: fluent,
                  precise, and confident in complex contexts.
                </p>

                <p class="screenreader-only">Language level:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">C1</li>
                </ul>
              </div>
            </li>

            <!-- == CITI Program ======================================= -->
            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">Authorship</h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Responsible Conduct of Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Covers the ethical responsibilities of authors, the criteria
                  used to decide who qualifies as an author, and how to
                  recognise problematic authorship practices.
                  <br><br><a href="https://www.citiprogram.org/verify/?w84586628-0ab2-4dbe-832c-70ba821f5d03-52728905" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">RCR</li>
                  <li class="credential-pill credential-pill--score">
                    Publication Ethics
                  </li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">Conflict of Interest</h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Responsible Conduct of Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Explains the types of conflicts of interest and commitment,
                  why they undermine research, and the strategies used to
                  manage or eliminate them. <br><br><a href="https://www.citiprogram.org/verify/?w14878cff-9b65-49bf-a688-b19c0476c688-52728906" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">RCR</li>
                  <li class="credential-pill credential-pill--score">
                    Research Integrity
                  </li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">Data Management</h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Responsible Conduct of Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Covers managing data across a research project:
                  documentation for reproducibility, plus the ethical and
                  compliance questions around data ownership, sharing, and
                  protection. <br><br><a href="https://www.citiprogram.org/verify/?w29ad4803-bc39-4024-a2a0-fa4aaa18acd6-52728907" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">RCR</li>
                  <li class="credential-pill credential-pill--score">
                    Reproducibility
                  </li>
                  <li class="credential-pill credential-pill--gpa">
                    Data Governance
                  </li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Internet-based Research
                </h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Human-based Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Looks at the ethical and regulatory questions raised by
                  studying people online: consent, privacy expectations, and
                  the risks of using web-sourced data.
                  <br><br><a href="https://www.citiprogram.org/verify/?we279123e-5980-4178-9fd3-7b5c3737d613-52728904" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">
                    Human Research
                  </li>
                  <li class="credential-pill credential-pill--score">
                    Online Data Ethics
                  </li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">Plagiarism</h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Responsible Conduct of Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Defines plagiarism and its common forms, and shows how to
                  credit sources properly so that others' ideas and words are
                  never presented as your own.
                  <br><br><a href="https://www.citiprogram.org/verify/?w6ff78328-e1a0-4901-ba3d-7f8612d49538-52728908" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">RCR</li>
                  <li class="credential-pill credential-pill--score">
                    Citation Practice
                  </li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="35" height="35" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Privacy and Confidentiality
                </h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Human-based Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Defines privacy and confidentiality, identifies research
                  methods that raise privacy concerns, and covers standard
                  ways to protect participants' information, including
                  relevant laws. <br><br><a href="https://www.citiprogram.org/verify/?wa833454f-8bed-4edc-b389-16646b6a2353-52728903" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">
                    Human Research
                  </li>
                  <li class="credential-pill credential-pill--score">
                    Data Protection
                  </li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Research Involving Human Subjects
                </h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Responsible Conduct of Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Introduces the ethical principles behind research with
                  people: informed consent, weighing risks against benefits,
                  and protecting participants. <br><br><a href="https://www.citiprogram.org/verify/?w3d28bc48-9ceb-448d-9681-0f90ad0d1707-52728909" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">RCR</li>
                  <li class="credential-pill credential-pill--score">
                    Informed Consent
                  </li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/citiprogram.svg" alt="CITI Program Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">Research Misconduct</h3>

                <p class="screenreader-only">Issuer and Department:</p>
                <p class="credential-card__sub">
                  CITI Program · Responsible Conduct of Research
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Describes the three practices that make up research
                  misconduct (fabrication, falsification, and plagiarism) and
                  how allegations are handled. <br><br><a href="https://www.citiprogram.org/verify/?wf5616b1b-dc18-4f4d-b670-4f655d0725a0-52728910" target="_blank" rel="noopener noreferrer" class="credential-card__link">View certificate ↗</a>
                </p>

                <p class="screenreader-only">Areas of expertise:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--cert">RCR</li>
                  <li class="credential-pill credential-pill--score">
                    Research Integrity
                  </li>
                </ul>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <!-- == Recognition ==================================== -->
      <section class="fade-in" id="recognition" data-nav="Recognition" aria-label="Recognition">
        <!-- == Awards =========================================== -->
        <div class="section-label">
          <h2 class="section-label__text">Awards</h2>
          <span class="section-label__line" aria-hidden="true"></span>
        </div>

        <p class="section-lead">
          Recognition for entrepreneurial initiative, ideas, and leadership.
        </p>

        <div class="stack-group stack-group--credentials" id="awards" data-nav="Awards" aria-label="Awards">
          <ul class="stack-group__items stack-group__items--credentials">
            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/valleyventurementors.svg" alt="Valley Venture Mentors Official Logo" width="25" height="25" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  VVM Startup Accelerator Award
                </h3>

                <p class="screenreader-only">Awarded by:</p>
                <p class="credential-card__sub">Valley Venture Mentors</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  VVM is a Western Massachusetts nonprofit that selects
                  high-growth startups for a competitive accelerator — pairing
                  founders with senior mentors, investors, and early funding.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>Selected from a competitive regional applicant pool</li>
                  <li>
                    Received funding and a place in the Summer Accelerator
                    cohort
                  </li>
                  <li>
                    Pitched live to a room of investors and defended product,
                    traction, and roadmap
                  </li>
                </ul>

                <p class="screenreader-only">Category:</p>
                <div class="credential-card__meta">
                  <p class="credential-pill credential-pill--award">
                    Funding &amp; Mentorship
                  </p>
                </div>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/haroldgrinspoonfoundation.svg" alt="Harold Grinspoon Foundation Official Logo" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Recognition Award of Entrepreneurial Spirit
                </h3>

                <p class="screenreader-only">Awarded by:</p>
                <p class="credential-card__sub">
                  <a href="https://hgf.org/" target="_blank" rel="noopener noreferrer" class="credential-card__link">Grinspoon Entrepreneurship Initiative</a>
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  The Harold Grinspoon Foundation's Entrepreneurship
                  Initiative recognises student entrepreneurs across Pioneer
                  Valley colleges who have built real ventures with
                  demonstrated traction — not ideas, but businesses already in
                  motion.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    Recognised for founding SkipSchoolMakeMoney — a live
                    apparel brand with 1,000+ orders shipped internationally
                  </li>
                </ul>

                <p class="screenreader-only">Category:</p>
                <div class="credential-card__meta">
                  <p class="credential-pill credential-pill--award">
                    Entrepreneurship
                  </p>
                </div>
                <p class="credential-card__org-desc" style="padding-top: 1em">
                  <a href="https://georgedreemer.com/public_img/education/certifications/other/harold_grinspoon_foundation-entrepreneurial_spirit-certificate.pdf" target="_blank" rel="noopener noreferrer" class="credential-card__link">View award ↗</a>
                </p>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/yisrael.svg" alt="Israel Emblem" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  National Essay Award — "Rescue of the Bulgarian Jews during
                  WW II"
                </h3>
                <p class="screenreader-only">Awarded by:</p>
                <p class="credential-card__sub">
                  Israeli-Bulgarian Institute
                </p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  A national competition commemorating one of WWII's most
                  remarkable acts of collective resistance — Bulgaria is one
                  of the only Nazi-allied states that protected its entire
                  Jewish population from deportation.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    Prize: an official trip to Israel with a meeting with
                    government officials — a diplomatic recognition reserved
                    for the winning essayists
                  </li>
                </ul>

                <p class="screenreader-only">Category:</p>
                <div class="credential-card__meta">
                  <p class="credential-pill credential-pill--award">
                    Diplomacy
                  </p>
                </div>
                <p class="credential-card__org-desc" style="padding-top: 1em">
                  <a href="https://georgedreemer.com/public_img/education/certifications/other/israel_bulgaria_institute-certificate.pdf" target="_blank" rel="noopener noreferrer" class="credential-card__link">View award ↗</a>
                </p>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/ryla.svg" alt="RYLA Rotary International Emblem" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">RYLA Award (RYLArian)</h3>

                <p class="screenreader-only">Awarded by:</p>
                <p class="credential-card__sub">Rotary International</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Rotary Youth Leadership Awards (RYLA) is an official Rotary
                  International leadership program. It is an intensive
                  multi-day retreat of workshops, team exercises, and
                  leadership training, run locally by Rotary clubs and
                  districts.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    RYLArian award is one of Rotary's most recognized youth
                    development distinctions
                  </li>
                </ul>

                <p class="screenreader-only">Category:</p>
                <div class="credential-card__meta">
                  <p class="credential-pill credential-pill--award">
                    Leadership
                  </p>
                </div>
                <p class="credential-card__org-desc" style="padding-top: 1em">
                  <a href="https://georgedreemer.com/public_img/education/certifications/rotary/rotary-rylarian-certificate.pdf" target="_blank" rel="noopener noreferrer" class="credential-card__link">View award ↗</a>
                </p>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/ryla.svg" alt="RYLA Rotary International Emblem" width="30" height="30" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  RYLA Debate Winner Award
                </h3>

                <p class="screenreader-only">Awarded by:</p>
                <p class="credential-card__sub">Rotary Bourgas-Pyrgos</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Awarded for winning the debate competition, which is the
                  culmination of the RYLA seminar. It is judged on
                  argumentation, composure, and public speaking skills in
                  front of Rotarians and program leaders.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    Won the debate competition among the RYLA cohort of
                    Rotary-nominated youth from across the district
                  </li>
                </ul>

                <p class="screenreader-only">Category:</p>
                <div class="credential-card__meta">
                  <span class="credential-pill credential-pill--award">Public Speaking</span>
                </div>
                <p class="credential-card__org-desc" style="padding-top: 1em">
                  <a href="https://georgedreemer.com/public_img/education/certifications/rotary/rotary-ryla_debate-certificate.pdf" target="_blank" rel="noopener noreferrer" class="credential-card__link">View award ↗</a>
                </p>
              </div>
            </li>
          </ul>
        </div>

        <!-- == Organizations & Community ======================== -->
        <div class="section-label">
          <h2 class="section-label__text">Organizations &amp; Community</h2>
          <span class="section-label__line" aria-hidden="true"></span>
        </div>

        <p class="section-lead">
          Serving the community, fellow entrepreneurs, and students.
        </p>

        <div class="stack-group stack-group--credentials" id="organizations" data-nav="Organizations" aria-label="Organizations">
          <ul class="stack-group__items stack-group__items--credentials">
            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/rotary.svg" alt="Rotary International Logo" width="25" height="25" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Rotaract "Plovdiv-Puldin"
                </h3>

                <p class="screenreader-only">Title:</p>
                <p class="credential-card__sub">Member</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  Rotary International's global network for young
                  professionals in over 180 countries.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>The youngest Rotaract member in the chapter</li>
                  <li>
                    Organised concerts, fundraisers, and a Red Cross blood
                    donation drive for local causes
                  </li>
                </ul>
                <br>

                <p class="screenreader-only">Abilities developed:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--award">Charity</li>
                  <li class="credential-pill credential-pill--award">Event Coordination</li>
                  <li class="credential-pill credential-pill--award">Community Building</li>
                  <li class="credential-pill credential-pill--award">Leadership</li>
                </ul>
                <p class="credential-card__org-desc" style="padding-top: 1em">
                  <a href="https://georgedreemer.com/public_img/education/certifications/rotary/rotary-rotaract_membership-certificate.pdf" target="_blank" rel="noopener noreferrer" class="credential-card__link">Verify membership ↗</a>
                </p>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/seedfundforinnovation.svg" alt="Seed Fund for Innovation Logo" width="25" height="25" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Seed Fund for Innovation
                </h3>

                <p class="screenreader-only">Title:</p>
                <p class="credential-card__sub">Committee Member</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  One of the few fully student-governed venture funds at a US
                  liberal arts college — a $1M endowment managed entirely by
                  undergraduates investing in student and alumni startups.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    Evaluated venture pitches and voted on investment
                    decisions as a committee member
                  </li>
                  <li>
                    Gained hands-on exposure to early-stage due diligence,
                    founder assessment, and fund governance
                  </li>
                </ul>

                <p class="screenreader-only">Abilities developed:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--award">Leadership</li>
                  <li class="credential-pill credential-pill--award">Funding Allocation</li>
                  <li class="credential-pill credential-pill--award">Venture Assessment</li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/umassentrepreneurshipclub.svg" alt="UMass Entrepreneurship Club Logo" width="25" height="25" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  UMass Entrepreneurship Club
                </h3>

                <p class="screenreader-only">Title:</p>
                <p class="credential-card__sub">Member</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  The student entrepreneurship community at UMass Amherst —
                  one of New England's largest public research universities,
                  with a well-connected startup ecosystem through the Isenberg
                  School of Management.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    Organised events and pitch competitions connecting student
                    founders with mentors and investors
                  </li>
                </ul>

                <p class="screenreader-only">Abilities developed:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--award">Entrepreneurship</li>
                  <li class="credential-pill credential-pill--award">Pitching</li>
                  <li class="credential-pill credential-pill--award">Networking</li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/berthiaume.svg" alt="Berthiaume Center Logo" width="25" height="25" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">
                  Berthiaume Student Innovators
                </h3>

                <p class="screenreader-only">Title:</p>
                <p class="credential-card__sub">Member</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  The Berthiaume Center for Entrepreneurship is UMass
                  Amherst's campus-wide hub for innovation and startup
                  activity — its student innovator programme runs the flagship
                  Innovation Challenge each year.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    Worked to coordinate speakers, judges, and logistics
                  </li>
                </ul>

                <p class="screenreader-only">Abilities developed:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--award">Entrepreneurship</li>
                  <li class="credential-pill credential-pill--award">Event Coordination</li>
                </ul>
              </div>
            </li>

            <li class="credential-card">
              <div class="credential-card__icon credential-card__icon--img">
                <img src="https://georgedreemer.com/public_img/general/misclogos/givingback.svg" alt="Giving Back Nederland Logo" width="25" height="25" loading="lazy">
              </div>
              <div class="credential-card__body">
                <h3 class="credential-card__title">Giving Back</h3>

                <p class="screenreader-only">Title:</p>
                <p class="credential-card__sub">Mentee</p>

                <p class="screenreader-only">Description:</p>
                <p class="credential-card__org-desc">
                  A highly selective mentorship programme at one of Den Haag's
                  leading colleges, pairing a small cohort of students with
                  senior professionals across Dutch banking, law, and the
                  judiciary.
                </p>

                <p class="screenreader-only">Details:</p>
                <ul class="credential-card__bullets">
                  <li>
                    Received direct mentorship and attended workshops led by
                    judges, lawyers, and banking executives
                  </li>
                </ul>

                <p class="screenreader-only">Abilities developed:</p>
                <ul class="credential-card__meta">
                  <li class="credential-pill credential-pill--award">Debating</li>
                  <li class="credential-pill credential-pill--award">Networking</li>
                  <li class="credential-pill credential-pill--award">Leadership</li>
                  </ul>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <!-- == Work ============================================ -->
      <section class="work-section fade-in" id="work" data-nav="Work" aria-label="Work">
        <div class="section-label">
          <h2 class="section-label__text">Work</h2>
          <span class="section-label__line" aria-hidden="true"></span>
        </div>

        <p class="section-lead">
          A curated selection of projects and collaborations that demonstrate
          my skills, creativity, and problem-solving abilities across various
          domains.
        </p>

        <div class="work-grid">
          <!-- DataSafari — featured -->
          <a class="work-card work-card--featured" href="/work/datasafari" data-gd-link="datasafari" aria-label="Explore DataSafari">
            <div class="work-card__media" aria-hidden="true">
              <span class="work-card__fallback">DataSafari</span>

              <picture>
                <!-- Desktop / tablet: near-square art -->
                <source media="(min-width: 46rem)" srcset="
                      https://georgedreemer.com/public_img/general/ogimages/datasafari-v5.png
                    " width="1200" height="1200"></source>

                <!-- Mobile (default): 1200x630 landscape -->
                <img class="work-card__image" src="https://georgedreemer.com/public_img/general/ogimages/datasafari-v2.png" alt="" width="1200" height="630" loading="lazy" decoding="async">
              </picture>
            </div>

            <div class="work-card__body">
              <span class="work-card__tag">Data Science</span>

              <h3 class="work-card__title">DataSafari</h3>

              <p class="work-card__desc">
                Complex data science, one function call. An open-source Python
                library that brings exploration, data preparation, statistical
                testing, and machine-learning workflows into a consistent,
                one-line API.
              </p>

              <p class="screenreader-only">Applied capabilities:</p>
              <ul class="work-card__skills" role="list" aria-label="Capabilities">
                <li>Statistical Inference</li>
                <li>ML Pipeline Design</li>
                <li>API Design</li>
                <li>CI/CD</li>
              </ul>

              <span class="work-card__cta">
                <span>Explore DataSafari</span>
                <span class="work-card__arrow" aria-hidden="true">→</span>
              </span>
            </div>
          </a>

          <!-- CryptoPandemic -->
          <a class="work-card" href="/work/cryptopandemic" data-gd-link="cryptopandemic" aria-label="Explore CryptoPandemic">
            <div class="work-card__media" aria-hidden="true">
              <span class="work-card__fallback">CryptoPandemic</span>

              <img class="work-card__image" src="https://georgedreemer.com/public_img/general/ogimages/cryptopandemic-v1.png" alt="" width="1200" height="630" loading="lazy" decoding="async">
            </div>

            <div class="work-card__body">
              <span class="work-card__tag">Web3 Analytics</span>

              <h3 class="work-card__title">CryptoPandemic</h3>

              <p class="work-card__desc">
                Cold on-chain analytics. Warm creative storytelling. A Web3
                brand engine combining holder research, AI-powered production,
                and community-native campaigns to turn audience insight into
                cultural relevance.
              </p>

              <p class="screenreader-only">Applied capabilities:</p>
              <ul class="work-card__skills" role="list" aria-label="Capabilities">
                <li>Audience Profiling</li>
                <li>Attribution Analytics</li>
                <li>Generative AI Pipelines</li>
                <li>Narrative Design</li>
              </ul>

              <span class="work-card__cta">
                <span>Explore CryptoPandemic</span>
                <span class="work-card__arrow" aria-hidden="true">→</span>
              </span>
            </div>
          </a>

          <!-- SkipSchoolMakeMoney -->
          <a class="work-card" href="/work/skipschoolmakemoney" data-gd-link="skipschoolmakemoney" aria-label="Explore SkipSchoolMakeMoney">
            <div class="work-card__media" aria-hidden="true">
              <span class="work-card__fallback">SkipSchoolMakeMoney</span>

              <img class="work-card__image" src="https://georgedreemer.com/public_img/general/ogimages/skipschoolmakemoney-v1.png" alt="" width="1200" height="630" loading="lazy" decoding="async">
            </div>

            <div class="work-card__body">
              <span class="work-card__tag">E-commerce</span>

              <h3 class="work-card__title">SkipSchoolMakeMoney</h3>

              <p class="work-card__desc">
                Underground streetwear built into an international e-commerce
                business: 20+ collections, 12,000+ followers, and 1000s of
                customers across three continents.
              </p>

              <p class="screenreader-only">Applied capabilities:</p>
              <ul class="work-card__skills" role="list" aria-label="Capabilities">
                <li>Product Development</li>
                <li>Guerilla Marketing</li>
                <li>Supply Chain Management</li>
                <li>Performance Analytics</li>
              </ul>

              <span class="work-card__cta">
                <span>Explore SkipSchoolMakeMoney</span>
                <span class="work-card__arrow" aria-hidden="true">→</span>
              </span>
            </div>
          </a>

          <!-- DREEMCORP -->
          <a class="work-card" href="/work/dreemcorp" data-gd-link="dreemcorp" aria-label="Explore DREEMCORP">
            <div class="work-card__media" aria-hidden="true">
              <span class="work-card__fallback">DREEMCORP</span>

              <img class="work-card__image" src="https://georgedreemer.com/public_img/general/ogimages/dreemcorp-v2.png" alt="" width="1200" height="630" loading="lazy" decoding="async">
            </div>

            <div class="work-card__body">
              <span class="work-card__tag">Content Marketing</span>

              <h3 class="work-card__title">DREEMCORP</h3>

              <p class="work-card__desc">
                A creative studio turning raw footage and brand ideas into
                platform-native content—delivering 100+ assignments for
                artists, athletes, and consumer brands, with 1M+ views.
              </p>

              <p class="screenreader-only">Applied capabilities:</p>
              <ul class="work-card__skills" role="list" aria-label="Capabilities">
                <li>Video Production</li>
                <li>Creative Direction</li>
                <li>Multi-Platform Content</li>
                <li>Client Delivery</li>
              </ul>

              <span class="work-card__cta">
                <span>Explore DREEMCORP</span>
                <span class="work-card__arrow" aria-hidden="true">→</span>
              </span>
            </div>
          </a>

          <!-- thoughtbubble -->
          <a class="work-card" href="/work/thoughtbubble" data-gd-link="thoughtbubble" aria-label="Explore thoughtbubble">
            <div class="work-card__media" aria-hidden="true">
              <span class="work-card__fallback">thoughtbubble</span>

              <img class="work-card__image" src="https://georgedreemer.com/public_img/general/ogimages/thoughtbubble-v1.png" alt="" width="1200" height="630" loading="lazy" decoding="async">
            </div>

            <div class="work-card__body">
              <span class="work-card__tag">Full-Stack Development</span>

              <h3 class="work-card__title">thoughtbubble</h3>

              <p class="work-card__desc">
                A knowledge-first social network, built from scratch: UI/UX,
                back end, and database. After multiple pivots and betas, it
                evolved to 900 registered users across the US and Europe.
              </p>

              <p class="screenreader-only">Applied capabilities:</p>
              <ul class="work-card__skills" role="list" aria-label="Capabilities">
                <li>UI/UX Design</li>
                <li>Back-End Architecture</li>
                <li>Database Architecture</li>
                <li>Visual Identity</li>
              </ul>

              <span class="work-card__cta">
                <span>Explore thoughtbubble</span>
                <span class="work-card__arrow" aria-hidden="true">→</span>
              </span>
            </div>
          </a>
        </div>
      </section>
    </div>
</main><div id="wb_root" class="root wb-layout-vertical"><div class="wb_sbg"></div><div id="wb_header_a1a20fda19b2000cf9270171a92a5587" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"></div></div><div id="wb_main_a1a20fda19b2000cf9270171a92a5587" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"></div></div><div id="wb_footer_a1a20fda19b2000cf9270171a92a5587" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="wb_footer_c" class="wb_element" data-plugin="WB_Footer" style="text-align: center; width: 100%;"><div class="wb_footer"></div><script>window._spDefer.add(function() {
			$(function() {
				var footer = $(".wb_footer");
				var html = (footer.html() + "").replace(/^\s+|\s+$/g, "");
				if (!html) {
					footer.parent().remove();
					footer = $("#footer, #footer .wb_cont_inner");
					footer.css({height: ""});
				}
			});
			});</script></div></div></div></div><script src="js/jquery-3.5.1.min.js" type="text/javascript"></script>
	<script src="js/common-bundle.js?ts=4192adf95259329958a63cb30e27f113" type="text/javascript" defer></script>{{hr_out}}<script>
    document.addEventListener('DOMContentLoaded', function () {
        window._spDefer.done();
    });
</script>
</body>
</html>
