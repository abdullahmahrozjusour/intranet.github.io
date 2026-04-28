<?php

namespace App\Http\Controllers\Web;

use App\Constants\Type;
use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Modal;
use App\Models\Role;
use App\Models\User;
use App\Repositories\MissionVision\MissionVisionInterface;
use App\Repositories\Announcement\AnnouncementInterface;
use App\Repositories\CeoMessage\CeoMessageInterface;
use App\Repositories\Contact\ContactInterface;
use App\Repositories\Director\DirectorInterface;
use App\Repositories\DownloadCenter\DownloadCenterInterface;
use App\Repositories\Event\EventInterface;
use App\Repositories\Link\LinkInterface;
use App\Repositories\Modal\ModalInterface;
use App\Repositories\News\NewsInterface;
use App\Repositories\Organization\OrganizationInterface;
use App\Repositories\Request\RequestInterface;
use App\Repositories\UsefulContact\UsefulContactInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class WebController extends Controller
{
    const REQUEST_NUMBER = 'FR-{YYMM}-{000000}';
    protected $modal;
    protected $link;
    protected $event;
    protected $announcement;
    protected $missionVision;
    protected $director;
    protected $useful;
    protected $contact;
    protected $download;
    protected $ceoMessage;
    protected $organization;
    protected $news;
    protected $request;

    public function __construct(
        ModalInterface $modal,
        LinkInterface $link,
        EventInterface $event,
        AnnouncementInterface $announcement,
        MissionVisionInterface $missionVision,
        DirectorInterface $director,
        UsefulContactInterface $useful,
        ContactInterface $contact,
        DownloadCenterInterface $download,
        CeoMessageInterface $ceoMessage,
        OrganizationInterface $organization,
        NewsInterface $news,
        RequestInterface $request,
    ) {
        $this->modal = $modal;
        $this->link = $link;
        $this->event = $event;
        $this->announcement = $announcement;
        $this->missionVision = $missionVision;
        $this->director = $director;
        $this->useful = $useful;
        $this->contact = $contact;
        $this->download = $download;
        $this->ceoMessage = $ceoMessage;
        $this->organization = $organization;
        $this->news = $news;
        $this->request = $request;
    }

    public function index()
    {
        $data = [];

        $data['ceoMessage'] = $this->ceoMessage->where(['type' => Type::TYPE_CEO_MESSAGE]);
        $columnType = 'type';

        $columnStatus = 'status';
        $statusActive = Status::STATUS_ACTIVE;
        $data['links'] = $this->link->where([$columnStatus => $statusActive]);

        $columnDate = 'date';
        $columnTime = 'time';
        $currentDate = Carbon::now()->format('Y-m-d');
        $currentTime = Carbon::now()->format('H:i:s');
        $data['events'] = $this->event->getUpComingEvents($columnDate, $currentDate, $columnTime, $currentTime, $columnStatus, $statusActive);

        $data['announcements'] = $this->announcement->getUpComingAnnouncements($columnDate, $currentDate, $columnStatus, $statusActive, $columnType);

        $oneDayBefore = Carbon::now()->subDay()->format('Y-m-d');
        $data['news'] = $this->news->getAllNewNews($columnStatus, $statusActive, $columnDate, $oneDayBefore);

        return view('pages.index', compact('data'));
    }

    public function organization()
    {
        $organ = $this->organization->getSingleDataWithMultiRelation(['children.children.children.children.children.children.children.children.children.children'], 'id', 'DESC');
        $data = [];
        if ($organ) {
            $data = $this->populateData($organ);
        }
        // Define file path
        $filePath = 'public/json/org.json'; // Replace with actual path

        // Delete the existing JSON file if it exists
        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

        // Create a new JSON file and save the data
        Storage::put($filePath, json_encode($data));
        // echo '<pre>'; print_r($data); echo '</pre>'; die();

        return view('pages.organization');
    }

    public function ourMission()
    {
        $relation = ['data'];
        $data = $this->missionVision->getOurMissionVisionData($relation);
        return view('pages.our-mission', compact('data'));
    }

    public function boardOfDirector()
    {
        $relation = ['data'];

        $data = $this->director->getOurDirectorDataWithCount($relation, 'data')->toArray();

        $data['data'] = array_chunk($data['data'], 2);

        return view('pages.directors', compact('data'));
    }

    public function usefulContacts()
    {
        $columnStatus = 'status';
        $statusActive = Status::STATUS_ACTIVE;
        $data['useful'] = $this->useful->where([$columnStatus => $statusActive]);
        $data['countries'] = Country::orderBy('name', 'ASC')->get()->toArray();
        return view('pages.usefull-contacts', compact('data'));
    }

    public function downloadCenter()
    {
        $columnStatus = 'status';
        $statusActive = Status::STATUS_ACTIVE;
        $data = $this->download->whereWithPaginateAndOrderByCreatedDESC([$columnStatus => $statusActive], 18);
        return view('pages.download-center', compact('data'));
    }

    public function contact(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required',
            'subject' => 'nullable|max:255',
            'message' => 'required'
        ]);

        $data = $this->contact->store($request->all());
        return back()->with('success', 'General Inquiry submitted successfully');
    }

    public function policy($type)
    {
        $modal = Modal::where('type', $type)->where('titleEn', 'Policies')->first();
        return view('pages.policy', compact('modal'));
    }

    public function procedure($type)
    {
        $modal = Modal::where('type', $type)->where('titleEn', 'Procedures')->first();
        return view('pages.procedure', compact('modal'));
    }

    private function populateData($organ)
    {
        $data = [];
        if (config('app.locale') == 'ar') {
            // $data['name'] = $organ->nameAr;
            // $data['name'] = $organ->nameAr;
            $data['name'] = $organ->designationAr;
        } else {
            // $data['name'] = $organ->nameEn;
            $data['name'] = $organ->designationEn;
        }
            $data['positionName'] = '';


        if (file_exists(public_path('storage/uploads/picture/' . $organ->image))) {
            $data['imageUrl'] = url('storage/uploads/picture/' . $organ->image);
        } elseif ($organ->id == 1) {
            $data['imageUrl'] = url('assets/imgs/ceo.png');
        } else {
            $data['imageUrl'] = url('assets/imgs/avatar.png');
        }

        $data['area'] = '';
        $data['profileUrl'] = $data['imageUrl'];
        $data['office'] = '';
        $data['tags'] = '';
        $data['isLoggedUser'] = '';
        $data['unit'] = [];

        // Recursively populate children
        if (isset($organ->children[0])) {
            $data['children'] = [];
            foreach ($organ->children as $child) {
                $data['children'][] = $this->populateData($child); // Recursive call
            }
        }

        return $data;
    }

    public function requestForm($slug = 'graphic-design')
    {
        $totalRequest = $this->request->getLastRequest();
        $requestId = 1001;
        if (isset($totalRequest->id)) {
            $requestId = $requestId + $totalRequest->id;
        }
        $requestIdNumber = str_replace(
            ['{YYMM}', '{000000}'],
            [Carbon::now()->format('ym'), sprintf('%06d', $requestId)],
            self::REQUEST_NUMBER
        );

        $departments = Role::all()->pluck('name');

        if ($slug == 'graphic-design') {
            return view('pages.form', compact('requestIdNumber', 'slug', 'departments'));
        }

        return abort(404, 'Form not found');
    }


    public function storeRequest($request, $slug)
    {
        try {

            // Extract all form data except token
            $requestMetaData = $request->except(['_token', 'requestId']);

            // Department role from form
            // $departmentRole = $request->department;
            $departmentRole = 'Information Technology (IT)';


            // Find workflow users
            $hod = User::role($departmentRole)->firstOrFail(); // required
            $manager = User::role($departmentRole . ' Manager')->first(); // optional
            $implementor = User::role($departmentRole . ' Implementor')->first(); // optional
            dd($hod);
            $args = [
                'requestId'        => $request->requestId,
                'meta'             => json_encode($requestMetaData),
                'type'             => $slug,
                'status'           => 'SUBMITTED',
                'department_role'  => $departmentRole,
                'hod_id'           => $hod->id,
                'manager_id'       => $manager?->id,
                'implementor_id'   => $implementor?->id,
                'current_owner_id' => $hod->id, // first owner = HOD
            ];
            // Store the request



            $newRequest = $this->request->store($args);

            // Optional: Notify HOD
            // Mail::to($hod->email)->send(new NewRequestMail($newRequest));

            return back()->with('success', 'Request submitted successfully');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }



    public function requestFormSubmit(Request $request, $slug)
    {
        $type = $request->input('tab');

        $request->validate([
            'requestDate' => 'required|max:255',
            'requestId' => 'nullable|max:255',
            'requestType' => 'required',
            'applicantName' => 'required',
            'applicantContactNumber' => 'nullable|max:255',
            'applicantEmail' => 'nullable|max:255',
            'department' => '',
            'newRequest' => '',
            'modificationRequestOfPreviousDesign' => '',
            'deliveryDate' => '',
            'justificationForTheUrgentRequest' => '',
            'purposeOfTheRequest' => '',
            'requestType' => '',
            'brief' => '',
            'areYouEmployee' => '',
        ],);

        return $this->storeRequest($request, $type);
    }


    public function changRequestSubmit(Request $request, $slug)
    {
        // Log::debug('Form Submitted:', $request->all());
        $type = $request->input('tab');
        $request->validate([
            'namechange' => 'required',
            'nameMaker' => 'required',
            'nameChecker' => 'required',
            'brief' => 'required',
            'risks' => 'required|in:1,2,3',
            'scenarios' => 'required',
            'process' => 'required',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'department' => 'required',
            'signature' => 'required',
            'aprDepartment' => 'required',
            'aprSignature' => 'required',
            'cancel' => 'required',
            'completed' => 'required',
            'postponed' => 'required',
            'fallBack' => 'required',
        ]);

        return $this->storeRequest($request, $type);
    }


    public function itRequestSubmit(Request $request, $slug)
    {
        // Log::debug('Form Submitted:', $request->all());
        $type = $request->input('tab');
        $request->validate([
            'fullname' => 'required',
            'empID' => 'required',
            'department' => 'required',
            'jobTitle' => 'required',
            'contact' => 'required',
            'administration' => 'required',
            'status' => '',
            'equipment' => '',
            'applications' => '',
            'communication' => '',
            'addtional' => '',
            's_name' => 'required',
            's_job' => 'required',
            's_sign' => 'required',
            's_date' => 'required',
            'supportSector' => '',
            'comments' => '',
            'date' => 'required|date',
            'signature' => '',
            'acknowledgment_name' => '',
            'acknowledgment_job' => '',
            'acknowledgment_management' => '',
            'acknowledgment_date' => '',
            'acknowledgment_Signature' => '',
            'IS_name' => '',
            'IS_title' => '',
            'IS_management' => '',
            'IS_date' => '',
            'IS_sign' => '',
            'infor_name' => '',
            'infor_job' => '',
            'infor_date' => '',
            'infor_sign' => '',
            'infor_comments' => '',
        ]);

        return $this->storeRequest($request, $type);
    }

    public function mediaRequestSubmit(Request $request, $slug)
    {
        // Log::debug('Form Submitted:', $request->all());
        // dd( $request->all());
        $type = $request->input('tab');

        $request->validate([
            'requestDate' => 'required|max:255',
            'requestId' => 'nullable|max:255',
            'applicantName' => 'required',
            'applicantContactNumber' => 'nullable|max:255',
            'applicantEmail' => 'nullable|max:255',
            'department' => '',
        ],);

        return $this->storeRequest($request, $type);
    }


    public function approveRequest($requestId, $actionByUser, $skipNext = false)
    {
        $requestModel = $this->request->find($requestId);
        if (!$requestModel) {
            throw new \Exception("Request not found");
        }

        // Only current owner can act
        if ($requestModel->current_owner_id != $actionByUser->id) {
            throw new \Exception("You are not allowed to approve this request");
        }

        // Workflow logic
        if ($requestModel->current_owner_id == $requestModel->hod_id) {
            // HOD approves
            if ($skipNext || !$requestModel->manager_id) {
                $requestModel->current_owner_id = $requestModel->implementor_id;
                $requestModel->status = 'PENDING_IMPLEMENTOR';
            } else {
                $requestModel->current_owner_id = $requestModel->manager_id;
                $requestModel->status = 'PENDING_MANAGER';
            }
        } elseif ($requestModel->current_owner_id == $requestModel->manager_id) {
            // Manager approves
            $requestModel->current_owner_id = $requestModel->implementor_id;
            $requestModel->status = 'PENDING_IMPLEMENTOR';
        } elseif ($requestModel->current_owner_id == $requestModel->implementor_id) {
            // Implementor approves → complete
            $requestModel->status = 'COMPLETED';
            $requestModel->approved_at = now();
            $requestModel->current_owner_id = null;
        }

        $requestModel->save();

        return $requestModel;
    }


    public function approve(Request $request, $requestId)
    {
        $user = auth()->user();

        try {
            $skipNext = $request->input('skip_next', false);
            $updatedRequest = $this->approveRequest($requestId, $user, $skipNext);

            return back()->with('success', 'Request updated to next stage successfully');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }


    public function reject(Request $request, $requestId)
    {
        $user = auth()->user();
        $requestModel = $this->request->find($requestId);

        if ($requestModel->current_owner_id != $user->id) {
            return back()->with('error', 'You cannot reject this request');
        }

        // Send back to previous owner (simple example)
        if ($user->id == $requestModel->manager_id) {
            $requestModel->current_owner_id = $requestModel->hod_id;
            $requestModel->status = 'REJECTED_BY_MANAGER';
        } elseif ($user->id == $requestModel->implementor_id) {
            $requestModel->current_owner_id = $requestModel->manager_id;
            $requestModel->status = 'REJECTED_BY_IMPLEMENTOR';
        }

        $requestModel->save();
        return back()->with('success', 'Request rejected and sent back');
    }
}
