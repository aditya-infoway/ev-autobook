<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\State;
use App\Models\City;

class AjaxLocationController extends Controller
{
    /**
     * Return states for a given country id.
     * Response: [{ id, name, code }, ...]
     */
    public function states($countryId)
    {
        // Optional: validate numeric
        if (!is_numeric($countryId)) {
            return response()->json([], 400);
        }

        $states = State::where('countryId', $countryId)
                       ->orderBy('stateName')
                       ->get(['id', 'stateName', 'iso2']);

        return response()->json($states);
    }

    /**
     * Return cities for a given state id.
     * Response: [{ id, name }, ...]
     */
    public function cities($stateId)
    {
        // Optional: validate numeric
        if (!is_numeric($stateId)) {
            return response()->json([], 400);
        }

        $cities = City::where('stateId', $stateId)
                      ->orderBy('cityName')
                      ->get(['id', 'cityName']);

        return response()->json($cities);
    }

    public function group()
    {
        $group = Group::where('delete', false)
                    ->orderBy('id')
                    ->get(['id', 'groupName','role']);

        return response()->json($group);
    }

    public function branchGroup()
    {
        $group = Group::where('delete', false)
                    ->whereIn('id', [30,31,34,35])
                    ->orderBy('id')
                    ->get(['id', 'groupName','role']);

        return response()->json($group);
    }

}
