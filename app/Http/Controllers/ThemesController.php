<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemesRequest;
use App\Models\ImagesTheme;
use App\Models\Themes;
use DB;
use App\Helpers\Response;
use Exception;
use Str;

class ThemesController extends Controller
{
    // function __construct()
    // {
    //      $this->middleware('permission:light_house.list|light_house.manage', ['only' => ['index','show']]);
    //      $this->middleware('permission:light_house.manage', ['only' => ['create', 'store','edit','update','destroy']]);
    // }
    public function index()
    {
        return view('master-theme.index');
    }


    public function create()
    {
        // $data = $this->createEditData();
        return view('master_theme.create');
    }

    public function edit(Themes $themes)
    {
        // $data = $this->createEditData();
        $data['themes'] = $themes;
        return view('master-theme.create', $data);
    }

    public function store(ThemesRequest $request)
    {
        $imageStore = [
            'start_page_theme'=>$request->file('start_page_theme'),
            'guide_page_theme'=>$request->file('guide_page_theme'),
            'payment_page_theme'=>$request->file('payment_page_theme'),
            'mode_page_theme'=>$request->file('mode_page_theme'),
        ];
        try {
            DB::beginTransaction();
            $themes = Themes::create($request->all());
            foreach ($imageStore as $key => $image) {
                if ($image) {
                    $path = $image->store('backgrounds', 'public');
                    ImagesTheme::create([
                        'id_images_theme' => (string) Str::uuid(),
                        'image' => $path,
                        'status_images_theme' => 1,
                        'id_theme' => $themes->id_theme,
                    ]);
                }
            }
            DB::commit();
            return Response::success(null, 'Data successfully created!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return Response::errorCatch($th);
        }
    }

    public function update(ThemesRequest $request, Themes $themes){
        $imageStore = [
            'start_page_theme' => $request->file('start_page_theme'),
            'guide_page_theme' => $request->file('guide_page_theme'),
            'payment_page_theme' => $request->file('payment_page_theme'),
            'mode_page_theme' => $request->file('mode_page_theme'),
        ];

        try {
            DB::beginTransaction();
            $themes->update($request->all());
            foreach ($imageStore as $key => $image) {
                if ($image) {
                    $path = $image->store('backgrounds', 'public');
                    $imageTheme = ImagesTheme::where('id_theme', $themes->id_theme)
                        ->where('image', 'like', '%' . $key . '%')
                        ->first();

                    if ($imageTheme) {
                        $imageTheme->update([
                            'image' => $path,
                            'status_images_theme' => 1,
                        ]);
                    } else {
                        ImagesTheme::create([
                            'id_images_theme' => (string) Str::uuid(),
                            'image' => $path,
                            'status_images_theme' => 1,
                            'id_theme' => $themes->id_theme,
                        ]);
                    }
                }
            }
            DB::commit();
            return Response::success(null, 'Data successfully updated!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return Response::errorCatch($th);
        }
    }


    public function list()
    {
        $themes = new Themes;
        return datatables()->of($themes->get())
            ->addIndexColumn()
            ->editColumn('nama_theme', function ($themes) {
                return '<span>'.$themes->nama_theme.' Theme</span>';
            })
            ->editColumn('status_theme', function ($themes) {
                if ($themes->status_theme == 1) {
                    return '<span class="badge rounded-pill bg-label-success">Active</span>';
                } else {
                    return '<span class="badge rounded-pill bg-label-danger">Inactive</span>';
                }
            })
            ->addColumn('actions', function ($row) {

                if(auth()->user()->hasPermissionTo('master-theme.manage')){
                    $icon = ($row->status_theme) ? "ti-circle-x" : "ti-circle-check";
                    $color = ($row->status_theme) ? "danger" : "success";
                    
                    $url = route('master-theme.update-status', $row->id_theme);

                    $btn = "<div class='d-flex justfiy-content-center'>
                        <a class='cursor-pointer mx-1 text-primary'>
                            <i class='tf-icons ti ti-file-text'></i>
                        </a>
                        <a href='".route('master-theme.edit', $row->id_theme)."' class='cursor-pointer mx-1 text-warning'>
                            <i class='tf-icons ti ti-edit' ></i>
                        </a>
                        <a title='Activate' data-url='{$url}' data-function='afterUpdateStatus' class='update-status cursor-pointer mx-1  text-{$color}'>
                            <i class='tf-icons ti {$icon}'></i>
                        </a>
                    </div>";
                } else {
                    $btn = "<i>No Permission</i>";
                }

                return $btn;
            })
            ->rawColumns(['status_theme', 'actions', 'nama_theme'])
            ->make(true);
    }
    public function update_status(string $id)
    {
        try {
            $data = Themes::where('id_theme', $id)->first();
            if (!$data) return Response::error(null, 'Data not found!');

            $data->status_theme = !$data->status_theme;
            $data->save();

            return Response::success(null, 'Status successfully changed!');
        } catch (Exception $e) {
            return Response::errorCatch($e);
        }
    }
}
