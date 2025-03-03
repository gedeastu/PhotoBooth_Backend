<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ThemesCollection;
use App\Models\EventManagement;
use App\Models\Themes;
use DB;
use Illuminate\Http\Request;

class ThemesApiController extends Controller
{
    public function index(){
        try {
            $themes = Themes::all();
            return new ThemesCollection(true, 'Data retrieved successfully!', $themes);

        } catch (\Throwable $th) {
            return new ThemesCollection(false, 'An error occurred while show the data.', null);
        }
    }

    public function list($id_event){
        try {
            $events= DB::table('events')->join('themes','themes.id_theme', '=', 'events.id_theme')
            ->select('themes.nama_theme','events.id_theme','events.id_event')
            ->where('events.id_event',$id_event)
            ->first();

            $imagesTheme = DB::table('images_theme')->select('images_theme.image','images_theme.nama_page')->where('images_theme.id_theme',$events->id_theme)->get();
            return new ThemesCollection(true, 'Data retrieved successfully!', $imagesTheme);
        } catch (\Throwable $th) {
           return new ThemesCollection(false, 'An error occurred while show the data.',null);
        }
    }
}
