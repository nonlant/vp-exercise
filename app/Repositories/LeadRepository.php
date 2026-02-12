<?php

namespace App\Repositories;

use Illuminate\Http\Request;

class LeadRepository
{
    public function buildLeadFromRequest(Request $request, ?string $source = null)
    {
        $received = $request->all();
        $field_map = [
            'first_name',
            'last_name',
            'email',
            'phone' => [
                'phone',
                'phone_number',
            ],
        ];

        $lead_data = [
            'ad_source' => $request->getAdSource(),
        ];

        foreach($field_map as $local => $field) {
            if(is_numeric($local)) {
                if(array_key_exists($field, $received)) {
                    $lead_data[$field] = $received[$field];
                    unset($received[$field]);
                }
            } elseif(is_array($field)) {
                // use the first one we come it
                foreach($field as $f) {
                    if(array_key_exists($f, $received)) {
                        $lead_data[$local] = $received[$f];
                        unset($received[$f]);
                        break;
                    }
                }
            } else {
                if(array_key_exists($field, $received)) {
                    $lead_data[$local] = $received[$field];
                    unset($received[$field]);
                } elseif(array_key_exists($local, $received)) {
                    $lead_data[$local] = $received[$local];
                    unset($received[$local]);
                }
            }
        }

        if(!empty($received)) {
            $lead_data['extra_data'] = $received;
        }

        // if a source was provided and the lead's source is empty, set it to the provided
        if(!is_null($source) && empty($lead_data['ad_source'])) {
            $lead_data['ad_source'] = $source;
        }

        if(!empty($lead_data['email'])) {
            $lead_data['email'] = clean_email($lead_data['email']);
        }

        if(!empty($lead_data['phone'])) {
            $lead_data['phone'] = clean_phone($lead_data['phone']);
        }

        // see if we need to clean up the name
        if(!empty($lead_data['first_name']) && str_contains($lead_data['first_name'], ' ') && empty($lead_data['last_name'])) {
            $name                    = explode(' ', $lead_data['first_name']);
            $lead_data['first_name'] = array_shift($name);
            $lead_data['last_name']  = implode(' ', $name);
        }

        $lead_data['valid'] = !empty($lead_data['email']) && !empty($lead_data['phone']);

        return $lead_data;
    }
}
