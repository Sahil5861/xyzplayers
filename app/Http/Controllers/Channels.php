<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Channel;
use App\Models\Genre;
use App\Models\Language;
use App\Models\ChannelGenre;
use App\Services\SyncService;
use Illuminate\Support\Facades\DB;



class Channels extends Controller
{
    public function index()
    {

        $languages = Language::where('status', 1)->whereNull('deleted_at')->get();
        return view('admin.channel.index', compact('languages'));
    }

    public function deletedChannel()
    {
        return view('admin.channel.deleted');
    }

    public function getChannelOrderList()
    {
        $this->data['channels'] = Channel::whereNull('deleted_at')->with('language')->orderBy('channel_number', 'asc')->get();
        // print_r($this->data['channels']); exit();
        $lockedChannels = [];
        $allChannels = [];
        // $lastChannel = $this->data['channels'][count($this->data['channels']) - 1]->channel_number;

        $lastChannel = null;

        if (!empty($this->data['channels']) && is_array($this->data['channels'])) {
            $lastItem = end($this->data['channels']);
            $lastChannel = $lastItem->channel_number ?? null;
        }

        $dataForLoop = [];
        for ($i = 1; $i < $lastChannel; $i++) {
            # code...
            $dataForLoop[$i] = "";
        }
        foreach ($this->data['channels'] as $key => $value) {
            # code...
            $allChannels[] = $value->channel_number;
            $dataForLoop[$value->channel_number] = $value;
            if ($value->position_locked == 1) {
                $lockedChannels[] = $value->channel_number;
            }
        }

        $this->data['dataForLoop'] = $dataForLoop;
        $this->data['allChannels'] = $allChannels;
        $this->data['lockedChannels'] = $lockedChannels;


        $this->data['genres'] = Genre::where('status', 1)->get();
        $this->data['total'] = $this->data['channels']->count();
        $this->data['languages'] = Language::where('status', 1)->whereNull('deleted_at')->get();

        $minChannelNo = $this->data['channels']->first()->channel_number ?? 1;
        $this->data['min_channel_no'] = $minChannelNo;

        // print_r($this->data['total']); exit();


        return view('admin.channel.dragdrop', $this->data);
    }


    public function getOrderedList(Request $request)
    {
        $query = Channel::whereNull('deleted_at')->with('language');

        // ✅ Filters
        if ($request->stream_type && $request->stream_type != '=') {
            $query->where('stream_type', $request->stream_type);
        }

        if ($request->genre && $request->genre != '=') {
            $query->where('genres', 'like', '%' . $request->genre . '%');
        }

        if ($request->language && $request->language != '=') {
            $query->where('channel_language', $request->language);
        }

        $channels = $query->orderBy('channel_number')->get();

        // 🔢 Prepare data (same as your logic)
        $lockedChannels = [];
        $allChannels = [];
        $lastChannel = $channels->last()->channel_number ?? 0;

        $dataForLoop = [];
        for ($i = 1; $i <= $lastChannel; $i++) {
            $dataForLoop[$i] = "";
        }

        foreach ($channels as $value) {
            $allChannels[] = $value->channel_number;
            $dataForLoop[$value->channel_number] = $value;

            if ($value->position_locked == 1) {
                $lockedChannels[] = $value->channel_number;
            }
        }

        $minChannelNo = $channels->first()->channel_number ?? 1;

        // ✅ AJAX response
        return response()->json([
            'html' => view('admin.channel.partials.dragdrop_list', compact('dataForLoop', 'lockedChannels', 'allChannels'))->render(),
            'min_channel_no' => $minChannelNo,
            'total' => $channels->count()
        ]);

    }


    public function getChannelList(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length");

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column'];
        $columnName = $columnName_arr[$columnIndex]['data'];
        $columnSortOrder = $order_arr[0]['dir'];
        $searchValue = $search_arr['value'];

        $status = $request->input('status');
        $language = $request->input('language');
        $type = $request->input('type');
        $stream_type = $request->input('stream_type');

        // ✅ BASE QUERY
        $baseQuery = Channel::query()->whereNull('channels.deleted_at');

        // ✅ APPLY STATUS FILTER
        if ($request->has('status') && $status != '') {
            $baseQuery->where('channels.status', $status);
        }

        if ($request->has('language') && $language != '') {
            $baseQuery->where('channels.channel_language', $language);
        }

        if ($request->has('stream_type') && $stream_type != '') {
            $baseQuery->where('channels.stream_type', $stream_type);
        }

        if ($request->has('type') && $type != '') {
            // $baseQuery->where('channels.channel_language', $language);

            if ($type == 'live_kids') {
                $baseQuery->where('kids_flag', 1);
            }
            elseif ($type == 'live_sports') {
                $baseQuery->where('sport_flag', 1);
            }
        }

        // ✅ TOTAL COUNTS (NO SEARCH)
        $totalRecords = (clone $baseQuery)->count();

        $activeRecords = (clone $baseQuery)->where('status', 1)->count();
        $inactiveRecords = (clone $baseQuery)->where('status', 0)->count();
        $deletedRecords = Channel::whereNotNull('deleted_at')->count(); 

        // ✅ APPLY SEARCH (ON CLONE)
        $filteredQuery = clone $baseQuery;

        if (!empty($searchValue)) {
            $filteredQuery->where(function ($q) use ($searchValue) {
                $q->where('channel_name', 'like', "%$searchValue%")
                    ->orWhere('channel_number', 'like', "%$searchValue%")
                    ->orWhere('channel_language', 'like', "%$searchValue%");
            });
        }

        // ✅ COUNT AFTER FILTER
        $totalRecordswithFilter = $filteredQuery->count();

        // ✅ FETCH DATA
        $records = $filteredQuery->with('language')
            ->orderBy($columnName, $columnSortOrder)
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = [];

        foreach ($records as $record) {


            if ($record->deleted_at) {
                $del_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-rotate-ccw"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>';
            } else {
                $del_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>';
            }

            if ($record->status == 1) {
                $status = '<a onchange="updateStatus(\'' . url('channel/update-status', base64_encode($record->id)) . '\')" href="javascript:void(0);"><label class="switch s-primary mr-2"><input type="checkbox" value="1" checked id="accountSwitch{{$record->id}}"><span class="slider round"></span></label> </a>';
            } else {
                $status = '<a onchange="updateStatus(\'' . url('channel/update-status', base64_encode($record->id)) . '\')" href="javascript:void(0);"><label class="switch s-primary   mr-2"><input type="checkbox" value="0" id="accountSwitch{{$record->id}}"><span class="slider round"></span></label></a>';
            }


            $link = $record->channel_link;

            $data_arr[] = [
                "channel_name" => $record->channel_name,
                "channel_number" => $record->channel_number,
                "channel_logo" => '<img src="' . $record->channel_logo . '" alt="" width="70">',
                "channel_language" => $record->language ? $record->language->title : '',
                // "channel_link" => '<a class="btn btn-primary mb-3 rounded bs-tooltip" data-toggle="tooltip" title="Click to open link" href="' . $record->channel_link . '" target="_blank" >Link</a>',

                "channel_link" => '<a class="btn btn-primary mb-3 rounded bs-tooltip" data-toggle="tooltip"  data-html="true" title="Click to open link<br>'.$link.' " href="' . $record->channel_link . '" target="_blank" >Link</a>',
                "status" => $status,
                "created_at" => date('j M Y h:i a', strtotime($record->updated_at)),
                "action" => '<div class="action-btn">
                                <a data-toggle="tooltip" class="swap-btn" data-number="'.$record->channel_number.'" title="Swap Channel"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-refresh-cw"><path d="M23 4v8h-8"></path><path d="M1 20v-8h8"></path><polyline points="16 4 20 4 20 8"></polyline><polyline points="8 20 4 20 4 16"></polyline></svg></a>
                                <a  href="edit-channel/' . base64_encode($record->id) . '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></a>
                                <a href="javascript:;" onclick="delete_item(\'' . base64_encode($record->id) . '\',\'channel\')">' . $del_icon . '</a>
                            </div>',
            ];
        }

        return response()->json([
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr,
            "totalRecords" => number_format($totalRecords),
            "activeRecords" => number_format($activeRecords),
            "inactiveRecords" => number_format($inactiveRecords),
            "deletedRecords" => number_format($deletedRecords),
        ]);
    }

    public function getDeletedChannelList(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // total number of rows per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value

        // Total records
        // Total records
        $totalRecords = Channel::select('count(*) as allcount')->whereNull('channels.deleted_at')->count();
        $inactiveRecords = Channel::select('count(*) as allcount')->where('status', '0')->whereNull('channels.deleted_at')->count();
        $activeRecords = Channel::select('count(*) as allcount')->where('status', '1')->whereNull('channels.deleted_at')->count();
        $deletedRecords = Channel::select('count(*) as allcount')->whereNotNull('channels.deleted_at')->count();


        $totalRecordswithFilter = Channel::select('count(*) as allcount')
            ->where('channel_name', 'like', '%' . $searchValue . '%')
            // ->where('channels.status', '=', 1)
            ->whereNotNull('channels.deleted_at')
            ->orWhere(function ($query) use ($searchValue) {
                $query->where('channels.channel_number', 'like', '%' . $searchValue . '%')
                    ->whereNotNull('channels.deleted_at');
            })

            ->orWhere(function ($query)  use ($searchValue) {
                $query->Where('channels.channel_language', 'like', '%' . $searchValue . '%')
                    ->whereNotNull('channels.deleted_at');
            })
            ->count();

        // Get records, also we have included search filter as well
        $records = Channel::orderBy($columnName, $columnSortOrder)
            // ->where('channels.status', '=', 1)
            ->whereNotNull('channels.deleted_at')
            ->where('channels.channel_name', 'like', '%' . $searchValue . '%')

            ->orWhere(function ($query) use ($searchValue) {
                $query->where('channels.channel_number', 'like', '%' . $searchValue . '%')
                    ->whereNotNull('channels.deleted_at');
            })

            ->orWhere(function ($query)  use ($searchValue) {
                $query->Where('channels.channel_language', 'like', '%' . $searchValue . '%')
                    ->whereNotNull('channels.deleted_at');
            })


            // ->orWhere('channels.description', 'like', '%' . $searchValue . '%')
            // ->orWhere('channels.contact_email', 'like', '%' . $searchValue . '%')
            ->select('channels.*')->with('language')
            // ->leftJoin('channels', 'channels.id', '=', 'Channel.Channel_id')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = array();

        foreach ($records as $record) {
            if ($record->status == 1) {
                $status = '<a onchange="updateStatus(\'' . url('channel/update-status', base64_encode($record->id)) . '\')" href="javascript:void(0);"><label class="switch s-primary mr-2"><input type="checkbox" value="1" checked id="accountSwitch{{$record->id}}"><span class="slider round"></span></label> </a>';
            } else {
                $status = '<a onchange="updateStatus(\'' . url('channel/update-status', base64_encode($record->id)) . '\')" href="javascript:void(0);"><label class="switch s-primary   mr-2"><input type="checkbox" value="0" id="accountSwitch{{$record->id}}"><span class="slider round"></span></label></a>';
            }

            if ($record->deleted_at) {
                $del_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-rotate-ccw"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>';
            } else {
                $del_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>';
            }

            // <a href="'.route('admin.channel.recoverChannel',base64_encode($record->id)).'" data-toggle="tooltip" title="Undo Channel" class="undo-channel">'.$del_icon.'</a>

            $data_arr[] = array(
                "channel_name" => $record->channel_name,
                "channel_number" => $record->channel_number,
                "channel_logo" => $record->channel_logo,
                // "channel_genre" => $record->channel_genre,
                "channel_language" => $record->language ? $record->language->title : '',
                // "channel_link" => '<a class="btn btn-primary mb-3 rounded bs-tooltip" data-toggle="tooltip"  data-html="true" title="Click to open link<br>Hello Wolrd !!" href="' . $record->channel_link . '" target="_blank" >Link</a>',
                "channel_link" => '
                    <div class="custom-tooltip-wrapper">
                        <a class="btn btn-primary mb-3 rounded"
                        href="' . $record->channel_link . '"
                        target="_blank">
                        Link
                        </a>

                        <div class="custom-tooltip-box">
                            <div>Click to open link</div>
                            <div>Hello World !!</div>
                        </div>
                    </div>
                    ',
                "status" => $status,

                "created_at" => date('j M Y h:i a', strtotime($record->created_at)),
                "action" => '<div class="action-btn">

                        <a data-toggle="tooltip" title="Undo Channel" onclick="undoChannel(' . $record->id . ')">' . $del_icon . '</a>
                      </div>',
            );
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr,
            "totalRecords" => number_format($totalRecords),
            "activeRecords" => number_format($activeRecords),
            "inactiveRecords" => number_format($inactiveRecords),
            "deletedRecords" => number_format($deletedRecords),
        );

        echo json_encode($response);
    }

    public function recoverChannel($id)
    {
        $id = base64_decode($id);
        $update = Channel::where('id', $id)->update(['deleted_at' => null]);
        if ($update) {
            return back()->with('message', 'Channel recover successfully');
        } else {
            return back()->with('message', 'Something went wrong');
        }
    }

    public function addChannel()
    {
        $this->data['languages'] = Language::where('status', 1)->get();
        $this->data['genres'] = Genre::where('status', 1)->get();
        return view('admin.channel.add', $this->data);
    }

    public function editChannel($id)
    {
        $channel = Channel::where('id', base64_decode($id))->first();
        $this->data['channel'] = $channel;
        $this->data['languages'] = Language::where('status', 1)->get();
        $this->data['genres'] = Genre::where('status', 1)->get();
        $this->data['channelGenre'] = explode(',', $channel->genres);
        return view('admin.channel.add', $this->data);
    }


    public function add(Request $request)
    {
        $request->validate([
            'channel_name' => 'required',
            'channel_number' => 'required',
            'channel_genre' => 'required',
            'stream_type' => 'required',
            'channel_link' => 'required',
        ]);

        $channel = !empty($request->id) ? Channel::firstwhere('id', $request->id) : new Channel();

        if (empty($request->id)) {
            $channel_exist = Channel::where('channel_name', $request->channel_name)->first();

            if ($channel_exist) {
                return back()->with('message', 'This Channel name already exists');
            }
            $channel->channel_number = $request->channel_number;
        }

        $channel->channel_name = $request->channel_name;
        $channel->channel_logo = $request->channel_logo;
        $channel->channel_bg = $request->channel_bg;
        $channel->channel_description = $request->channel_description;
        $channel->channel_language = $request->channel_language ?? null;
        $channel->channel_link = $request->channel_link;
        $channel->backup_url = $request->bk_url ?? null;
        $channel->stream_type = $request->stream_type;
        $channel->genres = implode(',', $request->channel_genre);
        $channel->status = $request->status;
        $channel->sport_flag = $request->sport_flag ?? 0;
        $channel->kids_flag = $request->kids_flag ?? 0;



        if ($channel->save()) {
            $message = !empty($request->id) ? 'Channel updated successfully' : 'Channel created successfully';

            // print_r($channel->toArray());exit;

            $sync = new SyncService();

            $sync->post(
                'channel',
                [
                    'channel' => $channel->toArray()
                ],
                'Channel Sync Failed'
            );


            return back()->with('message', $message);
        }
        else{
            return back()->with('message','Something went wrong');
        }
    }

    public function destroy(Request $request)
    {
        $channel = Channel::where('id', base64_decode($request->id))->first();
        // $channel->deleted_at = time();
        if ($channel) {
            $channel->delete();

            $sync = new SyncService();

            $sync->post(
                'channel-delete',
                [
                    'id' => $request->id
                ],
                'Channel Delete Sync Failed'
            );
            echo json_encode(['message', 'Channel deleted successfully']);
          
        } else {
            echo json_encode(['message', 'Channel not deleted successfully']);            
        }
    }
    
    public function updateStatus($id)
    {
        $channel = Channel::find(base64_decode($id));
        if ($channel) {
            $channel->status = $channel->status == '1' ? '0' : '1';
            $channel->save();

            $sync = new SyncService();

            $sync->post(
                'channel-update-status',
                [
                    'id' => $id
                ],
                'Channel Status Sync Failed'
            );


            echo json_encode(['message', 'Channel status updated successfully']);
        } else {
            echo json_encode(['message', 'Something went wrong!!']);
        }
    }

    public function checkChannelName(Request $request)
    {
        $channel = $request->channel_name;
        $query = Genre::where('title', $channel)->first();
        if ($query) {
            return false;
        } else {
            return true;
        }
    }

    public function checkChannelNumber(Request $request)
    {
        $channel = $request->channel_number;
        $query = Channel::where('channel_number', $channel)->whereNull('deleted_at')->first();

        if ($query) {
            return false;
        } else {
            if (isset($request->id)) {
                Channel::where('id', $request->id)->update(['channel_number' => $channel]);
            }
            return true;
        }
    }

    public function downloadSampleCsv()
    {

        $last_channel_number = \App\Models\Channel::max('channel_number');


        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="channels_sample.csv"',
        ];

        $columns = [
            'Channel Number',
            'Channel Name',
            'Channel Logo',
            'Channel Background',
            'Genre',
            'Language',
            'Stream Type',    // M3u8 / YoutubeLive
            'Channel Link',
            'Backup Url',
            'Status',         // Active / Inactive
            'Channel Description',
        ];

        $sampleRow = [
            $last_channel_number + 1,
            'Sports HD',
            'https://example.com/logo.png',
            'https://example.com/bg.png',
            'Sports',
            'English - US',
            'M3u8',
            'https://example.com/stream.m3u8',
            'https://example.com/backup.m3u8',
            'Active',
            'Live sports channel',
        ];

        $callback = function () use ($columns, $sampleRow) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);   // header row
            fputcsv($file, $sampleRow); // sample data row
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importCsv(Request $request)
    {
        try {
            $request->validate([
                'csv_file' => 'required|file|mimes:csv,txt'
            ]);

            $filePath = $request->file('csv_file')->getRealPath();

            if (!file_exists($filePath)) {
                return response()->json([
                    'status' => false,
                    'message' => 'File not found!'
                ], 400);
            }

            $file = fopen($filePath, 'r');

            if (!$file) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unable to open file!'
                ], 400);
            }

            $header = fgetcsv($file);

            if (!$header) {
                return response()->json([
                    'status' => false,
                    'message' => 'CSV header missing or invalid!'
                ], 400);
            }

            $imported = 0;
            $failedRows = [];



            $syncChannels = [];

            while (($row = fgetcsv($file)) !== false) {

                try {
                    $data = array_combine($header, $row);

                    if (!$data) {
                        throw new \Exception('Header mismatch or invalid row format');
                    }

                    // Language check
                    $language = Language::where('title', $data['Language'])->first();

                    if (!$language) {
                        throw new \Exception('Language not found: ' . $data['Language']);
                    }


                    $types = ['M3u8', 'YoutubeLive', 'Custom'];


                    if (!in_array($data['Stream Type'], $types)) {
                        $failedRows[] = [
                            'channel_number' => $data['Channel Number'] ?? 'N/A',
                            'error' => 'Invalid Stream Type: ' . $data['Stream Type']
                        ];
                        continue; // skip this row
                    }



                    $is_exists = Channel::where('channel_number', $data['Channel Number'])->first();
                    if ($is_exists){                       
                        $is_exists->update(
                            [
                                'channel_name'         => $data['Channel Name'] ?? null,
                                'channel_logo'         => $data['Channel Logo'] ?? null,
                                'channel_bg'           => $data['Channel Background'] ?? null,
                                'genres'               => $data['Genre'] ?? null,
                                'channel_language'     => $language->id,
                                'stream_type'          => $data['Stream Type'] ?? null,
                                'channel_link'         => $data['Channel Link'] ?? null,
                                'backup_url'           => $data['Backup Url'] ?? null,
                                'status'               => ($data['Status'] ?? '') === 'Active' ? 1 : 0,
                                'channel_description'  => $data['Channel Description'] ?? null,
                            ]
                        );
                    }

                    $channel = Channel::create(
                        [
                            'channel_number'       => $data['Channel Number'] ?? null,
                            'channel_name'         => $data['Channel Name'] ?? null,
                            'channel_logo'         => $data['Channel Logo'] ?? null,
                            'channel_bg'           => $data['Channel Background'] ?? null,
                            'genres'               => $data['Genre'] ?? null,
                            'channel_language'     => $language->id,
                            'stream_type'          => $data['Stream Type'] ?? null,
                            'channel_link'         => $data['Channel Link'] ?? null,
                            'backup_url'           => $data['Backup Url'] ?? null,
                            'status'               => ($data['Status'] ?? '') === 'Active' ? 1 : 0,
                            'channel_description'  => $data['Channel Description'] ?? null,
                        ]
                    );

                    $syncChannels[] = $channel->toArray();

                    $imported++;
                } catch (\Exception $e) {

                    $failedRows[] = [
                        'channel_number' => $data['Channel Number'] ?? 'N/A',
                        'error' => $e->getMessage()
                    ];

                    continue; // skip this row
                }
            }

            fclose($file);

            $sync->post(
                'channel-import-csv',
                [
                    'channels' => $syncChannels
                ],
                'Channel CSV Import Sync Failed'
            );

            return response()->json([
                'status' => true,
                'message' => "$imported channels imported successfully!",
                'failed_count' => count($failedRows),
                'failed_rows' => $failedRows
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function swapChannelNumber(Request $request)
    {

        // print_r($request->all()); exit;


        $channel1 = Channel::where('channel_number', $request->old_channel_number)->first();
        $channel2 = Channel::where('channel_number', $request->new_channel_number)->first();

        if ($request->old_channel_number == $request->new_channel_number) {
            return response()->json([ 'success' => false, 'message' => 'Both channel numbers are the same'], 200);
        }

        if (!$channel1) {
            return response()->json([ 'success' => false, 'message' => 'Channel with number ' . $request->old_channel_number . ' not found'], 200);
        }

        if (!$channel2) {
            return response()->json([ 'success' => false, 'message' => 'Channel with number ' . $request->new_channel_number . ' not found'], 200);
        }



        if ($channel1 && $channel2) {
            $tempNumber = $channel1->channel_number;
            $channel1->channel_number = $channel2->channel_number;
            $channel2->channel_number = $tempNumber;

            $channel1->save();
            $channel2->save();


            $sync = new SyncService();

            $sync->post(
                'channel-swap-number',
                [
                    'old_channel_number' => $request->old_channel_number,
                    'new_channel_number' => $request->new_channel_number,
                ],
                'Channel Swap Sync Failed'
            );
            return response()->json([ 'success' => true, 'message' => 'Channels swapped successfully']);
        } else {
            return response()->json([ 'success' => false, 'message' => 'One or both channels not found'], 404);
        }
    }

    public function saveChannelOrders(Request $request)
    {
        $channels = $request->input('channels', []);
        $minRange = (int) $request->input('min_range', 1);

        if ($minRange < 1) $minRange = 1;

        if (empty($channels)) {
            return response()->json([
                'success' => false,
                'message' => 'No channels to update.'
            ]);
        }

        // 🔒 Locked channel IDs collect karo
        $lockedIds = [];
        foreach ($channels as $ch) {
            if ((int)$ch['position_locked'] === 1) {
                $lockedIds[] = (int)$ch['id'];
            }
        }

        // 🔢 Locked channels ke current numbers lao
        $lockedChannelNumbers = [];
        if (!empty($lockedIds)) {
            $lockedChannelNumbers = Channel::whereIn('id', $lockedIds)
                ->pluck('channel_number')
                ->toArray();
        }

        // 🎯 Available numbers generate karo (locked skip)
        $unlockedCount = count($channels) - count($lockedIds);
        $availableNums = [];
        $counter       = $minRange;
        $safety        = 0;

        while (count($availableNums) < $unlockedCount) {
            if (!in_array($counter, $lockedChannelNumbers)) {
                $availableNums[] = $counter;
            }
            $counter++;
            if (++$safety > 10000) break;
        }

        // 🔄 Update channels
        
        DB::transaction( function () use ($channels, $availableNums) {
            $numPointer = 0;
            // all updates

            foreach ($channels as $ch) {
                $id     = (int) $ch['id'];
                $locked = (int) $ch['position_locked'];
    
                if ($locked === 1) {
                    Channel::where('id', $id)->update([
                        'position_locked' => 1
                    ]);
                } else {
                    if (isset($availableNums[$numPointer])) {

                        $this->moveConflictingChannel($id, $availableNums[$numPointer]);


                        Channel::where('id', $id)->update([
                            'channel_number'  => $availableNums[$numPointer],
                            'position_locked' => 0,
                        ]);
                        $numPointer++;
                    }
                }
            }
        });

        $sync = new SyncService();

        $sync->post(
            'channel-save-order',
            [
                'channels' => $channels,
                'min_range' => $minRange
            ],
            'Channel Order Sync Failed'
        );

        return response()->json([
            'success' => true,
            'message' => 'Channel order updated successfully.',
        ]);
    }

    private function moveConflictingChannel($channelId, $newNumber)
    {
        $existingChannel = Channel::where('channel_number', $newNumber)
            ->where('id', '!=', $channelId)
            ->first();

        if ($existingChannel) {

            // $lastNumber = Channel::max('channel_number') + 1;
            static $lastNumber = null;

            if ($lastNumber === null) {
                $lastNumber = Channel::max('channel_number');
            }

            $lastNumber++;

            $existingChannel->update([
                'channel_number' => $lastNumber
            ]);
        }
    }


    public function shiftNumbers(Request $request)
    {
        $request->validate([
            'start_index' => 'required|integer|min:1'
        ]);

        $startIndex = (int) $request->start_index;

        DB::beginTransaction();

        try {

            $channels = Channel::orderBy('id')->get();

            $channelNumber = $startIndex;

            foreach ($channels as $channel) {

                $channelNumber++;

                $channel->update([
                    'channel_number' => $channelNumber
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Channel numbers updated successfully.'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
