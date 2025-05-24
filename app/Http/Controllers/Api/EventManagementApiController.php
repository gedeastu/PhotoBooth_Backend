<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventManagementRequest;
use App\Http\Resources\EventManagementCollection;
use App\Models\EventManagement;
use DB;
use App\Helpers\Response;

class EventManagementApiController extends Controller
{
    public function index(){
        try {
            $events = EventManagement::all();
            return new EventManagementCollection(true, 'Data retrieved successfully!', $events);

        } catch (\Throwable $th) {
            return new EventManagementCollection(false, 'An error occurred while show the data.', null);
        }
    }

    public function update_status(EventManagementRequest $request){
        try {
            dd($request);
        } catch (\Throwable $th) {
            return new EventManagementCollection(false, 'An error occurred while show the data.', null);
        }
    }

    public function store(EventManagementRequest $request)
    {
        try {
            DB::beginTransaction();
            if ($request->hasFile('tema_photobooth')) {
                $filePath = $request->file('tema_photobooth')->store('themes', 'public');
                $request->merge(['tema_photobooth' => $filePath]);
            }
            $event = EventManagement::create($request->all());
            
            DB::commit();
            return new EventManagementCollection(true, 'Data Successfully Created',$event);
        } catch (\Throwable $th) {
            DB::rollBack();
            return new EventManagementCollection(false, 'An error occurred while creating the data.', null);
        }
    }

    public function getById($id_event){
        try {
            $eventName = EventManagement::find($id_event)->toArray();
            return new EventManagementCollection(true, 'Data retrieved successfully!', $eventName);
        } catch (\Throwable $th) {
            return new EventManagementCollection(false, $th->getMessage(), null);
        }
    }


}
