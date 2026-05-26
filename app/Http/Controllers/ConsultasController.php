<?php

namespace App\Http\Controllers;

use App\Models\Soldier;
use App\Models\Quarter;
use App\Models\Service;
use App\Models\ArmyCorp;
use App\Models\Company;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{

    public function soldado()
    {
        $soldado = Soldier::find(1);

        return [
            'soldado' => $soldado,
            'cuerpo' => $soldado->armyCorp,
            'cuartel' => $soldado->quarter,
            'compañia' => $soldado->company,
            'servicios' => $soldado->services,
        ];
    }

    
    public function cuartel()
    {
        $cuartel = Quarter::find(1);

        return [
            'cuartel' => $cuartel,
            'soldados' => $cuartel->soldiers,
        ];
    }


    public function servicio()
    {
        $servicio = Service::find(1);

        return [
            'servicio' => $servicio,
            'soldados' => $servicio->soldiers,
        ];
    }

    public function armyCorp()
    {
        $armyCorp = ArmyCorp::find(1);

        return [
            'cuerpo' => $armyCorp,
            'soldados' => $armyCorp->soldiers,
        ];
    }

    public function company()
    {
        $company = Company::find(1);

        return [
            'compañia' => $company,
            'soldados' => $company->soldiers,
        ];
    }


}



    