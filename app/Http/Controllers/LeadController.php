<?php

namespace App\Http\Controllers;

use App\Models\Source;
use App\Repositories\LeadRepository;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    protected LeadRepository $lead_repository;

    public function __construct(LeadRepository $lead_repository)
    {
        $this->lead_repository = $lead_repository;
    }

    public function store(Request $request)
    {
        // get the source record, which will be in request->user since that how the lead was authenticated
        /** @var Source $source */
        $source = $request->user();

        $lead = null;
        if(!empty($source)) {
            $lead_data = $this->lead_repository->buildLeadFromRequest($request);
            $lead = $source->leads()->create($lead_data);
        }

        if(empty($lead)) {
            $status = 400;
            $response = [
                'success' => 0,
                'message' => 'invalid data',

            ];
        } else {
            if($lead->isValid()) {
                $status = 201;
                $response = [
                    'success' => 1,
                    'message' => '',
                ];
            } else {
                $status = 400;
                $response = [
                    'success' => 0,
                    'message' => 'Bad Request - Lead is Invalid',
                ];
            }
        }

        return response()->json($response, $status);
    }
}
