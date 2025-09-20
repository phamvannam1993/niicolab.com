<head><meta name="google-site-verification" content="QvU3BcNJyjJFR0Qq5p68b2JlU5dkizpgkkYSjK6VqlY" />
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-S3CG396X80"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-S3CG396X80');
</script>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1.0">
    <title><?= (isset($title) && $title != '') ? $title : '' ?></title>
    <meta name="keywords" content="<?= (isset($keywords) && $keywords != '') ? $keywords : 'Niicolabs' ?>">
    <meta name="description" content="<?= (isset($description) && $description != '') ? $description : '' ?>">
    <meta name="csrf-token" content="VyBllmNgYXG10yJYpUvF6E2gPjUfaN0Rf2tWEJcX">
    <meta property="og:title" content="<?= (isset($title) && $title != '') ? $title : '' ?>">
    <meta property="og:description" content="<?= (isset($description) && $description != '') ? $description : '' ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Niicolabs">
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.png">

    <meta property="og:image:secure_url" content="<?= base_url() ?><?= (isset($meta_image) ? $meta_image : 'assets/images/logo.png') ?>">
    <meta property="og:image" content="<?= base_url() ?><?= (isset($meta_image) ? $meta_image : 'assets/images/logo.png') ?>">
    <?php if (isset($indexss) && $index == 1) { ?>
        <meta name="robots" content="index,follow">
    <?php } else { ?>
        <meta name="robots" content="noodp,noindex,nofollow" />
    <?php } ?>
    <link rel="canonical" href="<?= isset($canonical) ? $canonical : base_url() ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Fjalla+One|Kanit:300,400,500,600,700&amp;subset=thai,vietnamese">
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,400,500,700|Roboto:300,400,500,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/app1.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/app3.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/app2.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/footer.css?v=<?= time() ?>">
    <script src="/assets/js/jquery-3.3.1.min.js"></script>
</head>