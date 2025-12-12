<?php
use yii\helpers\Html;
?>

    <div id="alert-container-<?= $this->context->id ?>"
         class="fixed z-9999 <?= $position ?> flex flex-col space-y-2 max-w-sm w-full">

        <?php foreach ($flashes as $flash): ?>
            <div id="<?= $flash['id'] ?>"
                 class="alert-notification <?= $flash['classes'] ?> border-l-4 p-4 rounded shadow-lg transition-all duration-300 transform opacity-0 translate-y-2"
                 role="alert"
                 data-auto-close="<?= $autoCloseDelay ?>">

                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="mt-1 text-sm">
                            <?= nl2br(Html::encode($flash['message'])) ?>
                        </div>
                    </div>

                    <?php if ($showCloseButton): ?>
                        <button type="button"
                                class="ml-4 close-alert text-xl leading-none hover:opacity-75 focus:outline-none"
                                aria-label="Close">
                            &times;
                        </button>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

<?php
$js = <<<JS
function initAlerts() {
    const container = document.getElementById('alert-container-{$this->context->id}');
    if (!container) return;

    container.querySelectorAll('.alert-notification').forEach((alert, index) => {
        setTimeout(() => {
            alert.classList.remove('opacity-0', 'translate-y-2');
            alert.classList.add('opacity-100', 'translate-y-0');

            const progressFill = alert.querySelector('.progress-fill');
            if (progressFill) {
                setTimeout(() => {
                    progressFill.style.width = '0%';
                }, 10);
            }

            const autoCloseDelay = alert.getAttribute('data-auto-close');
            if (autoCloseDelay && parseInt(autoCloseDelay) > 0) {
                setTimeout(() => {
                    closeAlert(alert);
                }, parseInt(autoCloseDelay));
            }
        }, index * 150);
    });

    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('close-alert') || 
            e.target.closest('.close-alert')) {
            const alert = e.target.closest('.alert-notification');
            if (alert) {
                closeAlert(alert);
            }
        }
    });
}

function closeAlert(alert) {
    if (!alert || alert.classList.contains('closing')) return;
    
    alert.classList.add('closing');
    alert.classList.remove('opacity-100', 'translate-y-0');
    alert.classList.add('opacity-0', 'translate-y-2');
    
    setTimeout(() => {
        if (alert.parentNode) {
            alert.parentNode.removeChild(alert);
        }
    }, 300);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAlerts);
} else {
    initAlerts();
}
JS;

$this->registerJs($js);
?>