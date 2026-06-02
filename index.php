<?php
$data = json_decode(file_get_contents("portfolio.json"), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['personal_info']['name']; ?> | Portfolio</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>

<body>

    <!-- Animated Background -->
    <div class="background">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <!-- Navbar -->
    <nav>

        <div class="logo">
            <?= strtoupper(explode(" ", $data['personal_info']['name'])[0]); ?>
            <span><?= strtoupper(explode(" ", $data['personal_info']['name'])[1]); ?></span>
        </div>

        <ul>
            <?php foreach($data['navigation'] as $nav): ?>
                <li>
                    <a href="<?= $nav['link']; ?>">
                        <?= $nav['name']; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

    </nav>

    <!-- Hero Section -->
    <section class="hero">

        <!-- Left Content -->
        <div class="content">

            <h3><?= $data['personal_info']['welcome_message']; ?></h3>

            <h1><?= $data['personal_info']['name']; ?></h1>

            <div class="tag">
                ✨ <?= $data['personal_info']['title']; ?>
            </div>

            <p>
                <?= $data['about']['description']; ?>
            </p>

            <!-- Social Icons -->
            <div class="social">

                <a href="<?= $data['social_links']['github']; ?>" target="_blank">
                    <i class="fab fa-github"></i>
                </a>

                <a href="<?= $data['social_links']['linkedin']; ?>" target="_blank">
                    <i class="fab fa-linkedin"></i>
                </a>

                <a href="<?= $data['social_links']['instagram']; ?>" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>

                <a href="<?= $data['social_links']['facebook']; ?>" target="_blank">
                    <i class="fab fa-facebook"></i>
                </a>

            </div>

            <!-- Buttons -->
            <div class="buttons">

                <a href="<?= $data['buttons']['contact']['link']; ?>" class="btn btn-primary">
                    <?= $data['buttons']['contact']['text']; ?>
                </a>

                <a href="<?= $data['buttons']['portfolio']['link']; ?>" class="btn btn-secondary">
                    <?= $data['buttons']['portfolio']['text']; ?>
                </a>

            </div>

        </div>

        <!-- Right Image -->
        <div class="hero-image">

            <img src="<?= $data['personal_info']['profile_image']; ?>"
                 alt="<?= $data['personal_info']['name']; ?>">

        </div>

    </section>

</body>
</html>