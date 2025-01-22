<?php

namespace App\Http\Controllers;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeGenerator extends Controller
{
    public function __invoke(string $data)
    {
        $options = new QROptions;
        $options->version = 7;
        $options->outputBase64 = false;
        $options->eccLevel = EccLevel::H;

        // $options->addLogoSpace    = true;
        // $options->logoSpaceWidth  = 10;
        // $options->logoSpaceHeight = 10;

        return response((new QRCode($options))->render($data))
            ->header('Content-Type', 'image/svg+xml');
    }
}
