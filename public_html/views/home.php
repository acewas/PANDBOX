<section class="corporate-hero">
    <video class="hero-reel" autoplay muted loop playsinline poster="<?= e(url('assets/pandbox-operations-poster.jpg')) ?>" preload="metadata" aria-label="Pandbox software operations workflow">
        <source src="<?= e(url('assets/pandbox-operations.mp4')) ?>" type="video/mp4">
    </video>
    <button class="hero-reel-toggle" type="button" aria-label="Pause background video" aria-pressed="false"><i class="bi bi-pause-fill"></i><span>Pause</span></button>
    <div class="container hero-content">
        <p class="hero-kicker">Pandbox Inc. / Digital &amp; Infrastructure</p>
        <h1><span>Unboxing Hope</span><br> in Technology.</h1>
        <p class="hero-intro">Software, AI, cloud operations, research, and physical infrastructure designed as one dependable operating system.</p>
    </div>
    <div class="hero-actions">
        <a class="button button-gold" href="<?= e(url('services')) ?>">Explore services <i class="bi bi-arrow-down"></i></a>
        <a class="button button-outline" href="<?= e(url('contact')) ?>">Book a demo</a>
    </div>
</section>

<section class="proof-strip">
    <div class="container proof-grid">
        <div><strong>AI + Software</strong><span>Agents, APIs, Django, QA</span></div>
        <div><strong>Cloud Operations</strong><span>CI/CD, containers, DBA</span></div>
        <div><strong>Field Systems</strong><span>PV, CCTV, IoT, electrical</span></div>
    </div>
</section>

<section class="section section-impact">
    <div class="container impact-grid">
        <div><strong>1000+</strong><span>Digital Products</span></div>
        <div><strong>9+</strong><span>Years Experience</span></div>
        <div><strong>30+</strong><span>Cloud Solutions</span></div>
        <div><strong>100%</strong><span>Client Focus</span></div>
    </div>
</section>

<?php if ($projects !== []): ?>
    <section class="section section-soft" id="completed-projects">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Projects completed</p>
                <h2>Work built for real-world impact.</h2><a class="text-link" href="<?= e(url('projects')) ?>">View all projects <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-grid">
                <?php foreach ($projects as $project): ?>
                    <article class="content-card"><span class="category"><?= e(ucfirst($project['project_type'])) ?></span>
                        <h3><?= e($project['title']) ?></h3>
                        <p><?= e($project['summary']) ?></p><span class="meta"><?= e($project['location']) ?><?= $project['project_year'] ? ' / ' . e($project['project_year']) : '' ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($posts !== []): ?>
    <section class="section" id="latest-articles">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Editorial picks</p>
                <h2>Most Popular Blogs.</h2><a class="text-link" href="<?= e(url('blog')) ?>">Read all articles <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="content-card"><?php if ($post['category_name']): ?><span class="category"><?= e($post['category_name']) ?></span><?php endif; ?><h3><a href="<?= e(url('blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
                        <p><?= e($post['summary']) ?></p><span class="meta"><?= e(formatted_date($post['published_at'])) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="section technology-section">
    <div class="container panel">
        <div class="section-intro">
            <p class="eyebrow">Built with the right tools</p>
            <h2>Our technology stack</h2>
            <p>Modern, proven technologies for dependable and future-ready work.</p>
        </div>
        <div class="technology-grid">
            <?php foreach (['Python', 'C++', 'SQL', 'R', 'VS Code', 'PyCharm', 'WSL', 'Linux', 'AWS', 'Azure', 'Google Cloud', 'Docker', 'Kubernetes', 'Django', 'PV systems', 'Git', 'SketchUp', 'HOMER', 'LLMs', 'Word', 'PowerPoint'] as $technology): ?>
                <span><?= e($technology) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="contact-banner">
    <div class="container banner-inner">
        <div>
            <p class="eyebrow">Have a project in mind?</p>
            <h2>Let's make it happen.</h2>
            <p>Call or text us for inquiries, quotations, and project consultations.</p>
        </div>
        <a class="banner-phone" href="tel:0726785925"><i class="bi bi-telephone-fill"></i><span>CALL / TEXT<strong>0726 789 525</strong></span></a>
    </div>
</section>

<?php if ($jobs !== []): ?>
    <section class="section section-soft">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Careers</p>
                <h2>Grow with Pandbox Inc.</h2><a class="text-link" href="<?= e(url('careers')) ?>">View opportunities <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-grid">
                <?php foreach ($jobs as $job): ?>
                    <article class="content-card">
                        <h3><?= e($job['title']) ?></h3>
                        <p><?= e($job['location']) ?> / <?= e(ucwords(str_replace('_', '-', $job['employment_type']))) ?></p><a class="text-link" href="<?= e(url('careers/' . $job['slug'])) ?>">See role <i class="bi bi-arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>