<?php

namespace app\widgets;

use Yii;

class Alert extends \yii\base\Widget
{

    public $alertTypes = [
        'error'   => 'bg-[#FCD5BA] border-[#FF6633] text-[#FF6633]',
        'danger'  => 'bg-[#FCD5BA] border-[#FF6633] text-[#FF6633]',
        'success' => 'bg-[#E5FFDE] border-[#70C05B] text-[#70C05B]',
        'info'    => 'bg-blue-100 border-blue-400 text-blue-700',
        'warning' => 'bg-yellow-100 border-yellow-400 text-yellow-700'
    ];

    public $autoCloseDelay = 5000;

    public $position = 'top-4 right-4';

    public $showCloseButton = true;

    public function run()
    {
        $session = Yii::$app->session;
        $flashes = [];
        foreach (array_keys($this->alertTypes) as $type) {
            $flash = $session->getFlash($type);
            if ($flash) {
                foreach ((array) $flash as $i => $message) {
                    $flashes[] = [
                        'id' => $this->getId() . '-' . $type . '-' . $i,
                        'type' => $type,
                        'message' => $message,
                        'classes' => $this->alertTypes[$type]
                    ];
                }
                $session->removeFlash($type);
            }
        }

        if (empty($flashes)) {
            return '';
        }

        return $this->render('alert', [
            'flashes' => $flashes,
            'autoCloseDelay' => $this->autoCloseDelay,
            'position' => $this->position,
            'showCloseButton' => $this->showCloseButton,
        ]);
    }
}