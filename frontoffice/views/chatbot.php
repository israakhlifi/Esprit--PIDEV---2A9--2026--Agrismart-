<?php
$pageTitle   = 'Assistant agricole AgriSmart';
$currentPage = 'chatbot';

// URLs absolues construites côté PHP et passées au JS via data-attributes (pas de JS inline)
$base      = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
           . '://' . $_SERVER['HTTP_HOST']
           . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$urlReply  = $base . '/index.php?page=chatbot-reply';
$urlReset  = $base . '/index.php?page=chatbot-reset';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once __DIR__ . '/includes/head.php'; ?>
    <style>
        #chatbox {
            height: 420px;
            overflow-y: auto;
            background: #f8faf8;
            border-radius: .75rem;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: .6rem;
        }
        .msg-bubble {
            max-width: 80%;
            padding: .55rem .85rem;
            border-radius: 1rem;
            font-size: .92rem;
            line-height: 1.5;
        }
        .msg-user {
            align-self: flex-end;
            background: #2C7A46;
            color: #fff;
            border-bottom-right-radius: .2rem;
        }
        .msg-bot {
            align-self: flex-start;
            background: #fff;
            border: 1px solid #dee2e6;
            border-bottom-left-radius: .2rem;
            color: #333;
        }
        .msg-typing {
            align-self: flex-start;
            background: #e9ecef;
            color: #888;
            padding: .4rem .8rem;
            border-radius: 1rem;
            font-size: .82rem;
            font-style: italic;
        }
        .chip-btn {
            font-size: .78rem;
            border-radius: 2rem;
            padding: .25rem .7rem;
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/includes/spinner.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center mb-4 gap-3">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                     style="width:52px;height:52px;">
                    <i class="bi bi-robot fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 text-primary mb-0">Assistant agricole AgriSmart</h1>
                    <p class="text-muted small mb-0">
                        Bonjour <?= e($user->getNom()) ?> · Région : <?= e($user->getRegion() ?: 'non renseignée') ?>
                    </p>
                </div>
                <button id="btn-reset" class="btn btn-sm btn-outline-secondary ms-auto rounded-pill"
                        title="Effacer la conversation">
                    <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                </button>
            </div>

            <!-- Chatbox -->
            <div id="chatbox">
                <div class="msg-bubble msg-bot">
                    👋 Bonjour <strong><?= e($user->getNom()) ?></strong> !
                    Je suis votre assistant agricole. Posez-moi une question sur vos cultures,
                    l'irrigation, les maladies, le sol…
                </div>
            </div>

            <!-- Suggestions rapides -->
            <div class="d-flex flex-wrap gap-2 mt-3 mb-3">
                <button class="btn btn-outline-success chip-btn suggest"
                        data-msg="Comment traiter la rouille sur le blé ?">🍂 Rouille du blé</button>
                <button class="btn btn-outline-primary chip-btn suggest"
                        data-msg="Conseils irrigation goutte-à-goutte">💧 Irrigation</button>
                <button class="btn btn-outline-warning chip-btn suggest"
                        data-msg="Comment améliorer mon sol argileux ?">🌍 Sol argileux</button>
                <button class="btn btn-outline-danger chip-btn suggest"
                        data-msg="Comment protéger mes cultures du sirocco ?">🌬️ Sirocco</button>
                <button class="btn btn-outline-info chip-btn suggest"
                        data-msg="Conseils pour l'olivier">🫒 Olivier</button>
                <button class="btn btn-outline-secondary chip-btn suggest"
                        data-msg="Aide">❓ Aide</button>
            </div>

            <!-- Zone de saisie — URLs passées via data-attributes au JS externe -->
            <form id="chat-form"
                  data-reply-url="<?= e($urlReply) ?>"
                  data-reset-url="<?= e($urlReset) ?>"
                  class="d-flex gap-2"
                  onsubmit="return false;">
                <input type="text" id="chat-input" class="form-control rounded-pill"
                       placeholder="Posez votre question agricole…"
                       maxlength="500" autocomplete="off">
                <button type="button" id="btn-send" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
            <p class="text-muted text-center small mt-2">
                <i class="bi bi-info-circle me-1"></i>
                Pour des conseils personnalisés,
                <a href="<?= url('rendez-vous-form') ?>">prenez rendez-vous avec un expert</a>.
            </p>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php require_once __DIR__ . '/includes/scripts.php'; ?>
<script src="js/chatbot.js"></script>
</body>
</html>
