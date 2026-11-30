<?php
$page = "detail";
include "includes/apis.php";
$blogData22 = $blogData;
$slug = $_GET['slug'] ?? null;
$selectedBlog = null;

// Find blog by slug
if (!empty($slug) && !empty($blogData22['data'])) {
    foreach ($blogData22['data'] as $blog) {
        if ($blog['slug'] === $slug) {
            $selectedBlog = $blog;
            break;
        }
    }
}


?>

<html lang="en">

<head>
    <base href="https://dpseldeco.com">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_title']) : 'Blog Detail' ?></title>
    <meta name="description" content="<?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_description']) : 'Blog Detail' ?>">
    <meta name="keywords" content="">

    <script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home Page",
    "item": "https://dpseldeco.com/"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "Blog",
    "item": "https://dpseldeco.com/blog"
  },{
    "@type": "ListItem",
    "position": 3,
    "name": "Post Title",
    "item": "https://dpseldeco.com/blog/post-slug"
  }]
}
</script>

    <?php include "includes/head.php" ?>
    <style>
        /* CMS editor content: restore list & typography styles that Tailwind's reset removes */
        .blog-content ul {
            list-style: disc;
            margin: 1em 0;
            padding-left: 2.5em;
        }

        .blog-content ol {
            list-style: decimal;
            margin: 1em 0;
            padding-left: 2.5em;
        }

        .blog-content li {
            margin: 0.35em 0;
            padding-left: 0.25em;
            /* Editor sets white-space:pre on li which turns tag newlines into real breaks */
            white-space: normal !important;
        }

        /* Editor wraps li text in a block <p> — keep it on the marker line */
        .blog-content li > p {
            display: inline;
            margin: 0;
        }

        .blog-content li ul,
        .blog-content li ol {
            margin: 0.35em 0;
        }

        .blog-content p {
            margin: 1em 0;
        }

        .blog-content a {
            color: #223B71;
            text-decoration: underline;
        }

        .blog-content img {
            max-width: 100%;
            height: auto;
        }

        .blog-content table {
            border-collapse: collapse;
            width: 100%;
        }

        .blog-content table td,
        .blog-content table th {
            border: 1px solid #d1d5db;
            padding: 8px;
        }

        .blog-content blockquote {
            border-left: 4px solid #d1d5db;
            padding-left: 1em;
            margin: 1em 0;
            font-style: italic;
        }
    </style>
</head>

<body>

    <?php include "includes/header.php"; ?>

    <div class="main relative sm:top-[20px] sm:mb-[120px] mx-0 sm:mx-2">
        <section class="mt-10 mb-10">
            <div class="xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4 px-2">

                <?php if ($selectedBlog): ?>

                    

                    <!-- CATEGORIES -->
                    <div class="text-[#172B4D] text-[15px] tracking-[2px] mb-2">
                        CATEGORY:
                        <?php
                        $total = count($selectedBlog['categories']);
                        foreach ($selectedBlog['categories'] as $i => $cat): ?>
                            <strong><?= htmlspecialchars($cat['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- DATE -->
                    <?php
                    $date = $selectedBlog['date'] !== "0002-02-02"
                        ? $selectedBlog['date']
                        : $selectedBlog['created_at'];
                    ?>
                    <div class="text-[#172B4D] text-[15px] mb-1">
                        Published on <strong><?= date("d F Y", strtotime($date)) ?></strong>
                    </div>

                    <!-- TAGS -->
                    <div class="text-[#172B4D] text-[15px] mb-4">
                        Tags:
                        <?php
                        $total = count($selectedBlog['tag']);
                        foreach ($selectedBlog['tag'] as $i => $tag): ?>
                            <strong><?= htmlspecialchars($tag['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- MAIN TITLE -->
                    <h1 class="text-[#2B3C6B] text-[40px] font-bold leading-tight mb-4">
                        <?= htmlspecialchars($selectedBlog['main_title']) ?>
                    </h1>

                    <!-- MAIN DESCRIPTION -->
                    <div class="blog-content text-[#70747F] text-[20px] mb-10">
                        <?= $selectedBlog['main_description'] ?>
                    </div>

                    <!-- BLOG SECTIONS -->
                    <?php foreach ($selectedBlog['blogdetails'] as $detail): ?>
                        <div class="mb-12">

                            <?php if (!empty($detail['image_url'])): ?>
                            <img src="<?= $detail['image_url'] ?>"
                                alt="<?= ms_image_alt($detail, 'Blog section image') ?>"
                                class="w-full mb-4 rounded-[10px]" />
                            <?php endif; ?>

                            <?php if (!empty(trim((string)($detail['title'] ?? '')))): ?>
                            <h2 class="text-[#2B3C6B] text-[32px] md:leading-10 mt-3 font-semibold">
                                <?= htmlspecialchars($detail['title']) ?>
                            </h2>
                            <?php endif; ?>

                            <div class="blog-content w-[90%] text-[#70747F] text-[20px] mt-2">
                                <?= $detail['description'] ?>
                            </div>

                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <p class="text-red-600 text-lg">No blog found for this slug.</p>
                <?php endif; ?>

            </div>
        </section>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/foot.php"; ?>

</body>

</html>