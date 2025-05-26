<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemesRequest;
use App\Models\EventManagement;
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
        $data['information'] = [
            [
                'nama_page'=>'Start Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Start.png'
            ],
            [
                'nama_page'=>'Guide Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Guide.png'
            ],
            [
                'nama_page'=>'Payment Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Payment.png'
            ],
            [
                'nama_page'=>'Mode Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Mode.png'
            ],
            [
                'nama_page'=>'Layout Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Layout.png'
            ],
            [
                'nama_page'=>'Take Photo Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Take.png'
            ],
            [
                'nama_page'=>'Preview Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Preview.png'
            ],
            [
                'nama_page'=>'Send Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Send.png'
            ],
            [
                'nama_page'=>'Finish Page',
                'description'=>'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                'image'=>'/assets/img/pages/Finish.png'
            ],
        ];
        return view('master-theme.index',$data);
    }


    public function create()
    {
        // $data = $this->createEditData();
        return view('master-theme.create');
    }

    public function show(Themes $master_theme){
        $detail_theme = DB::table('images_theme')
            ->join('themes', 'themes.id_theme', '=', 'images_theme.id_theme')
            ->select('images_theme.*', 'themes.nama_theme')
            ->where('images_theme.id_theme', $master_theme->id_theme)
            ->get();
        $detail_theme->transform(function($item){
            $item->image = asset($item->image);
            $item->nama_page = str_replace('_', ' ', $item->nama_page);
            return $item;
        });
        dd($detail_theme);
        return Response::success($detail_theme,'Data is Retrieved!');
    }

    public function edit(Themes $master_theme){
        $data['images'] = DB::table('images_theme')
            ->join('themes', 'themes.id_theme', '=', 'images_theme.id_theme')
            ->select('images_theme.*', 'themes.nama_theme')
            ->where('images_theme.id_theme', $master_theme->id_theme)
            ->get();
        $data['themes'] = $master_theme;
        $data['imagesTheme'] = ImagesTheme::where('id_theme',$master_theme->id_theme)->get();
        return view('master-theme.create', $data);
    }


    public function store(ThemesRequest $request)
    {
        $imageStore = [
            'start_page_theme' => $request->file('start_page_theme'),
            'guide_page_theme' => $request->file('guide_page_theme'),
            'payment_page_theme' => $request->file('payment_page_theme'),
            'mode_page_theme' => $request->file('mode_page_theme'),
            'layout_page_theme'=> $request->file('layout_page_theme'),
            'take_page_theme'=> $request->file('take_page_theme'),
            'sticker_page_theme'=> $request->file('sticker_page_theme'),
            'send_page_theme'=> $request->file('send_page_theme'),
            'finish_page_theme'=> $request->file('finish_page_theme')
        ];

        try {
            DB::beginTransaction();
            $themes = Themes::create($request->all());
            foreach ($imageStore as $key => $image) {
                // dd($key);
                if ($image) {
                    $extension = $image->getClientOriginalExtension();
                    $filename = uniqid() . '.' . $extension;
                    $destination = public_path('backgrounds');
                    if (!file_exists($destination)) {
                        mkdir($destination, 0755, true);
                    }
                    $image->move($destination, $filename);
                    $relativePath = 'backgrounds/' . $filename;

                    ImagesTheme::create([
                        'id_images_theme' => (string) Str::uuid(),
                        'image' => $relativePath,
                        'status_images_theme' => 1,
                        'id_theme' => $themes->id_theme,
                        'nama_page'=> $key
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

    public function update(ThemesRequest $request, Themes $master_theme){
        $imageStore = [
            'start_page_theme' => $request->file('start_page_theme'),
            'guide_page_theme' => $request->file('guide_page_theme'),
            'payment_page_theme' => $request->file('payment_page_theme'),
            'mode_page_theme' => $request->file('mode_page_theme'),
            'layout_page_theme'=> $request->file('layout_page_theme'),
            'take_page_theme'=> $request->file('take_page_theme'),
            'sticker_page_theme'=> $request->file('sticker_page_theme'),
            'send_page_theme'=> $request->file('send_page_theme'),
            'finish_page_theme'=> $request->file('finish_page_theme')
        ];
        try {
            DB::beginTransaction();
            $master_theme->update($request->all());
            foreach ($imageStore as $key => $image) {
                if ($image) {
                    $fileName = uniqid() . '_' . $image->getClientOriginalName();
                    $destinationPath = public_path('backgrounds');
                    $image->move($destinationPath, $fileName);
                    $relativePath = 'backgrounds/' . $fileName;
                    ImagesTheme::updateOrCreate(
                        ['id_theme' => $master_theme->id_theme, 'nama_page' => $key],
                        ['image' => $relativePath]
                    );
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
                        <a data-bs-toggle='modal' class='cursor-pointer  w-2 mx-1 text-primary' data-id='{$row->id_theme}' onclick=detail($(this))>
                            <i class='tf-icons ti ti-file-text'></i>
                        </a>
                        <a href='".route('master-theme.edit', $row->id_theme)."' class='cursor-pointer mx-1 text-warning  w-2'>
                            <i class='tf-icons ti ti-edit' ></i>
                        </a>
                        <a title='Activate' data-url='{$url}' data-function='afterUpdateStatus' class='update-status cursor-pointer mx-1  text-{$color}  w-2'>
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
            if ($data->status_theme == 0) {
                EventManagement::where('id_theme', $id)->update(['id_theme' => null]);
            }
            return Response::success(null, 'Status successfully changed!');
        } catch (Exception $e) {
            return Response::errorCatch($e);
        }
    }
}
