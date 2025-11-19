<?php
$news = readJsonFile($newsFile);

function excerpt($text, $len = 200)
{
    $t = strip_tags($text);
    if (mb_strlen($t) <= $len) return $t;
    return mb_substr($t, 0, $len) . '...';
}

?>
<!doctype html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <title>Xəbərlər</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa
        }

        .card-news {
            margin-bottom: 18px;
        }

        .news-img {
            width: 160px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }

        .top-right {
            position: fixed;
            right: 20px;
            top: 20px;
            z-index: 999;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        .news-card:hover {
            transform: translateY(-3px);
            transition: 0.3s;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15) !important;
        }

    </style>
</head>
<body>

<div class="top-right">
    <?php if (isset($_SESSION['user'])): ?>
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <?= htmlspecialchars($_SESSION['user']['name']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="index.php?admin">Admin panel</a></li>
                <li><a class="dropdown-item" href="index.php?logout">Çıxış</a></li>
            </ul>
        </div>
    <?php else: ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
    <?php endif; ?>
</div>

<div class="modal-1">
    <div class="container py-5">
        <h1 class="mb-4">Son Xəbərlər</h1>
        <?php
        $n = [
                "id" => 1,
                "title" => "Bakıda Yeni Texnologiya Sərgisi Keçirildi",
                "description" => "Bugün Bakıda böyük texnologiya sərgisi keçirildi. Tədbirdə yerli və xarici şirkətlər öz yeni məhsullarını təqdim etdi. Süni intellekt, robototexnika və kibertəhlükəsizlik sahəsində yeniliklər nümayiş olundu.",
                "image" => "https://images.unsplash.com/photo-1522199710521-72d69614c702?auto=format&fit=crop&w=900&q=60",
                "date" => date("d.m.Y")
        ];
        ?>

        <div class="card mb-3 shadow-sm news-card">
            <div class="row g-0">

                <div class="col-md-4">
                    <img src="<?= $n['image'] ?>" class="img-fluid rounded-start h-100 object-fit-cover" alt="">
                </div>

                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($n['title']) ?></h5>

                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fa fa-calendar"></i> <?= $n['date'] ?>
                            </small>
                        </p>

                        <p class="card-text">
                            <?= nl2br(htmlspecialchars(excerpt($n['description'], 200))) ?>
                        </p>

                        <button class="btn btn-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#moreModal"
                                data-id="<?= $n['id'] ?>">
                            Daha çox <i class="fa fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php
    $n = [
            "id" => 1,
            "title" => "Bakıda Yeni Texnologiya Sərgisi Keçirildi",
            "description" => "Bu gün Bakıda böyük miqyaslı texnologiya sərgisi keçirildi. Tədbir həm yerli, həm də xarici şirkətlərin iştirak etdiyi, texnologiya sahəsində son yeniliklərin təqdim olunduğu əlamətdar bir hadisə kimi yadda qaldı. Sərgidə süni intellekt, robototexnika, kibertəhlükəsizlik və digər innovativ texnologiyalar sahəsindəki inkişaflar nümayiş olundu. Şirkətlər öz yeni məhsullarını və layihələrini təqdim edərək, gələcək texnoloji tendensiyalara dair vizyonlarını iştirakçılarla bölüşdülər.
            Eyni zamanda sərgidə startaplar üçün xüsusi seminarlar və təqdimatlar təşkil olundu. Bu seminarlar gənc təşəbbüskarlar və texnologiya həvəskarları üçün innovativ ideyaları öyrənmək və tətbiq etmək imkanı yaratdı. Tədbir çərçivəsində həmçinin interaktiv təcrübə zonaları yaradılmışdı, burada iştirakçılar texnologiyaları öz əlləri ilə sınaya, robotları idarə edə və süni intellekt sistemləri ilə qarşılıqlı əlaqə qura bildilər.
            Sərgi iştirakçıları üçün işgüzar görüşlər və şəbəkələşmə imkanları da nəzərdə tutulmuşdu. Bu, yerli və beynəlxalq şirkətlərin əməkdaşlıq imkanlarını genişləndirməsinə və yeni layihələr üçün tərəfdaşlar tapmasına şərait yaratdı. Tədbirin əsas məqsədi texnologiya sahəsində innovasiyaları təşviq etmək, yeni ideyaları inkişaf etdirmək və peşəkar əlaqələri gücləndirmək idi.
            İştirakçılar sərgini yüksək qiymətləndirərək, belə tədbirlərin sayının artırılmasını və texnologiya ekosisteminin inkişafı üçün daha çox platformaların yaradılmasını arzuladılar. Sərgi yalnız yeni texnologiyaların təqdimatı ilə məhdudlaşmayıb, həm də gələcək innovativ layihələr üçün ilham mənbəyi oldu və texnologiya sahəsində əməkdaşlığı gücləndirdi.",
            "image" => "https://images.unsplash.com/photo-1522199710521-72d69614c702?auto=format&fit=crop&w=1000&q=60",
            "date" => date("d.m.Y")
    ];
    ?>

    <div class="modal fade" id="moreModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title more-title"><?= $n['title'] ?></h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted more-date"><?= $n['date'] ?></p>
                    <div class="text-center mb-3">
                        <img src="<?= $n['image'] ?>" class="more-image img-fluid" style="max-height:600px;">
                    </div>
                    <div class="more-desc"><?= $n['description'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-2">
    <div class="container py-5">
        <?php
        $n = [
                "id" => 2,
                "title" => "Yeni Ekoloji Layihə Təqdim Olundu",
                "description" => "Bu gün şəhər parkında yeni ekoloji layihənin təqdimatı keçirildi. Layihə çərçivəsində şəhərin yaşıllıq sahələrinin artırılması, tullantıların düzgün idarə olunması və ətraf mühitin qorunması məqsədi ilə bir sıra tədbirlər planlaşdırılıb. Tədbirdə iştirakçılar üçün ağacəkmə aksiyaları, ətraf mühit haqqında seminarlar və interaktiv təcrübələr təşkil olunub. Həmçinin, məktəblilər üçün ekoloji maarifləndirmə proqramları da təqdim edildi. Layihənin əsas məqsədi şəhərdə sağlam həyat tərzini təşviq etmək və gələcək nəsillərə yaşıl mühit yaratmaqdır.",
                "image" => "https://images.unsplash.com/photo-1508780709619-79562169bc64?auto=format&fit=crop&w=1200&q=80",
                "date" => date("d.m.Y")
        ];
        ?>

        <div class="card mb-3 shadow-sm news-card">
            <div class="row g-0">

                <div class="col-md-4">
                    <img src="<?= $n['image'] ?>" class="img-fluid rounded-start h-100 object-fit-cover" alt="">
                </div>

                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($n['title']) ?></h5>

                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fa fa-calendar"></i> <?= $n['date'] ?>
                            </small>
                        </p>

                        <p class="card-text">
                            <?= nl2br(htmlspecialchars(excerpt($n['description'], 200))) ?>
                        </p>

                        <button class="btn btn-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#moreModal"
                                data-id="<?= $n['id'] ?>">
                            Daha çox <i class="fa fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php
    $n = [
            "id" => 1,
            "title" => "Bakıda Yeni Texnologiya Sərgisi Keçirildi",
            "description" => "Bu gün Bakıda böyük miqyaslı texnologiya sərgisi keçirildi. Tədbir həm yerli, həm də xarici şirkətlərin iştirak etdiyi, texnologiya sahəsində son yeniliklərin təqdim olunduğu əlamətdar bir hadisə kimi yadda qaldı. Sərgidə süni intellekt, robototexnika, kibertəhlükəsizlik və digər innovativ texnologiyalar sahəsindəki inkişaflar nümayiş olundu. Şirkətlər öz yeni məhsullarını və layihələrini təqdim edərək, gələcək texnoloji tendensiyalara dair vizyonlarını iştirakçılarla bölüşdülər.
            Eyni zamanda sərgidə startaplar üçün xüsusi seminarlar və təqdimatlar təşkil olundu. Bu seminarlar gənc təşəbbüskarlar və texnologiya həvəskarları üçün innovativ ideyaları öyrənmək və tətbiq etmək imkanı yaratdı. Tədbir çərçivəsində həmçinin interaktiv təcrübə zonaları yaradılmışdı, burada iştirakçılar texnologiyaları öz əlləri ilə sınaya, robotları idarə edə və süni intellekt sistemləri ilə qarşılıqlı əlaqə qura bildilər.
            Sərgi iştirakçıları üçün işgüzar görüşlər və şəbəkələşmə imkanları da nəzərdə tutulmuşdu. Bu, yerli və beynəlxalq şirkətlərin əməkdaşlıq imkanlarını genişləndirməsinə və yeni layihələr üçün tərəfdaşlar tapmasına şərait yaratdı. Tədbirin əsas məqsədi texnologiya sahəsində innovasiyaları təşviq etmək, yeni ideyaları inkişaf etdirmək və peşəkar əlaqələri gücləndirmək idi.
            İştirakçılar sərgini yüksək qiymətləndirərək, belə tədbirlərin sayının artırılmasını və texnologiya ekosisteminin inkişafı üçün daha çox platformaların yaradılmasını arzuladılar. Sərgi yalnız yeni texnologiyaların təqdimatı ilə məhdudlaşmayıb, həm də gələcək innovativ layihələr üçün ilham mənbəyi oldu və texnologiya sahəsində əməkdaşlığı gücləndirdi.",
            "image" => "https://images.unsplash.com/photo-1522199710521-72d69614c702?auto=format&fit=crop&w=1000&q=60",
            "date" => date("d.m.Y")
    ];
    ?>

    <div class="modal fade" id="moreModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title more-title"><?= $n['title'] ?></h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted more-date"><?= $n['date'] ?></p>
                    <div class="text-center mb-3">
                        <img src="<?= $n['image'] ?>" class="more-image img-fluid" style="max-height:600px;">
                    </div>
                    <div class="more-desc"><?= $n['description'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-3">
    <div class="container py-5">
        <?php
        [
                "id" => 3,
                "title" => "Müasir İncəsənət Festivalı Açıldı",
                "description" => "Şəhərdə müasir incəsənət festivalı öz işinə başladı. Festival çərçivəsində rəssamların, heykəltəraşların və performans sənətçilərinin əsərləri nümayiş olundu. Ziyarətçilər üçün interaktiv sərgilər, seminarlar və ustad dərsləri təşkil edildi. Festivalın məqsədi gənc sənətçilərin yaradıcılığını təşviq etmək və şəhərin mədəni həyatını zənginləşdirməkdir. Həmçinin, festival iştirakçıları üçün musiqi və teatr nümayişləri də təqdim olundu. Festivalın açılış mərasimi böyük maraqla qarşılandı və gələcəkdə ənənəvi olaraq davam etdirilməsi planlaşdırılır.",
                "image" => "https://images.unsplash.com/photo-1504198453319-5ce911bafcde?auto=format&fit=crop&w=1200&q=80",
                "date" => date("d.m.Y")
        ]
        ?>

        <div class="card mb-3 shadow-sm news-card">
            <div class="row g-0">

                <div class="col-md-4">
                    <img src="<?= $n['image'] ?>" class="img-fluid rounded-start h-100 object-fit-cover" alt="">
                </div>

                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($n['title']) ?></h5>

                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fa fa-calendar"></i> <?= $n['date'] ?>
                            </small>
                        </p>

                        <p class="card-text">
                            <?= nl2br(htmlspecialchars(excerpt($n['description'], 200))) ?>
                        </p>

                        <button class="btn btn-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#moreModal"
                                data-id="<?= $n['id'] ?>">
                            Daha çox <i class="fa fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php
    $n = [
            "id" => 3,
            "title" => "Bakıda Yeni Texnologiya Sərgisi Keçirildi",
            "description" => "Şəhərdə müasir incəsənət festivalı öz işinə başladı. Festival çərçivəsində rəssamların, heykəltəraşların və performans sənətçilərinin əsərləri nümayiş olundu. Ziyarətçilər üçün interaktiv sərgilər, seminarlar və ustad dərsləri təşkil edildi. Festivalın məqsədi gənc sənətçilərin yaradıcılığını təşviq etmək və şəhərin mədəni həyatını zənginləşdirməkdir. Həmçinin, festival iştirakçıları üçün musiqi və teatr nümayişləri də təqdim olundu. Festivalın açılış mərasimi böyük maraqla qarşılandı və gələcəkdə ənənəvi olaraq davam etdirilməsi planlaşdırılır.",
            "image" => "https://images.unsplash.com/photo-1522199710521-72d69614c702?auto=format&fit=crop&w=1000&q=60",
            "date" => date("d.m.Y")
    ];
    ?>

    <div class="modal fade" id="moreModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title more-title"><?= $n['title'] ?></h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted more-date"><?= $n['date'] ?></p>
                    <div class="text-center mb-3">
                        <img src="<?= $n['image'] ?>" class="more-image img-fluid" style="max-height:600px;">
                    </div>
                    <div class="more-desc"><?= $n['description'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'login.php';
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const newsData = <?=
            json_encode(array_values($news), JSON_UNESCAPED_UNICODE)
            ?>;

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-bs-target="#moreModal"]');
        if (!btn) return;

        const id = parseInt(btn.dataset.id);
        const item = newsData.find(x => x.id == id);
        if (!item) return;

        document.querySelector('.more-title').textContent = item.title;
        document.querySelector('.more-date').textContent = item.date;
        document.querySelector('.more-image').src = item.image;
        document.querySelector('.more-desc').innerHTML = item.description;
    });
</script>

</body>
</html>
