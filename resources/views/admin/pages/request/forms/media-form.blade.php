<script src="{{ asset('assets/js/tailwindcss.js') }}"></script>
<script src="{{ asset('assets/js/tailwind.js') }}"></script>
@yield('styleSheet')
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
@include('components.web.adminTailwind')
<input type="hidden" name="tab" class="activeTab" value="mediaRequest">
<input type="hidden" value="{{ $data['requestId'] ?? old('requestId') }}" name="requestId">



<div class="px-6 py-4 mx-auto">
    <div class="title border-2 rounded-lg border-primary mx-auto p-6">
        <div class="font-semibold text-xl text-[#8d1942] text-center font-shubuk">
            نموذج طلب خدمة إعلامية
        </div>

        <div class="font-semibold text-xl text-[#8d1942] text-center">MEDIA REQUEST FORM</div>

        {{-- <div class="grid grid-cols-2 gap-4 text-left mt-4 ">
            <div>
                <div class=" col-span-2 mt-2 flex form-group">
                    <label for="requestDate" class="flex justify-between"><span>Date Request</span>
                        <span class="font-shubuk">تاريخ
                            تقديم الطلب</span></label>
                    <input type="date" class="in-input w-full" value="2025-05-26" id="requestDate"
                        name="requestDate">
                </div>
            </div>

            <div class="form-group mt-2">
                <label for="requestId" class="flex justify-between"><span>Requests no.</span>
                    <span class="font-shubuk">رقم
                        الطلب</span></label>
                <input type="text" class="in-input" value="{{ $requestIdNumber }}" id="requestId" disabled
                    name="requestId" readonly="">
            </div>

        </div> --}}
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Applicant's Details </span> <span class="font-shubuk">معلومات مقدم الطلب</span>
    </div>

    <div class="grid grid-cols-1 gap-4 my-4">
        <div class=" grid grid-cols-6 gap-4 w-full items-center">
            <label for="applicantName" class="whitespace-nowrap col-span-1">Applicant name </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantName" name="applicantName"
                placeholder="" value="{{ old('applicantName', $data['applicantName'] ?? '') }}">
            <label for="applicantName" class="font-shubuk col-span-1 text-right">الاسم </label>
        </div>
        <div class="grid grid-cols-6 gap-4 w-full items-center">
            <label for="applicantContactNumber" class="whitespace-nowrap">Applicant contact no.
            </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantContactNumber"
                name="applicantContactNumber"
                value="{{ old('applicantContactNumber', $data['applicantContactNumber'] ?? '') }}" placeholder=" ">
            <label for="applicantContactNumber" class="font-shubuk text-right">التواصل رقم</label>
        </div>
        <div class="grid grid-cols-6 gap-4 w-full items-center">
            <label for="applicantEmail" class="whitespace-nowrap">Applicant e-mail </label>
            <input type="email" class="in-input w-full col-span-4" id="applicantEmail" name="applicantEmail"
                placeholder=" " value="{{ old('applicantEmail', $data['applicantEmail'] ?? '') }}">
            <label for="" class="font-shubuk text-right">البريد الإلكرتوني</label>
        </div>
        <div class="grid grid-cols-6 gap-4 w-full items-center">
            <label for="department">Department </label>
            <input type="text" class="in-input w-full col-span-4" id="department" name="department" placeholder=" "
                value="{{ old('department', $data['department'] ?? '') }}"">
            <label for="department" class="font-shubuk text-right">القسم</label>
        </div>

        <div class="grid grid-cols-6 gap-4 w-full items-center">
            <label for="department">Management</label>
            <input type="text" class="in-input w-full col-span-4" id="department" name="management" placeholder=" "
                value="{{ old('management', $data['management'] ?? '') }}">
            <label for="department" class="font-shubuk text-right">الإدارة</label>
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex justify-between items-center gap-2">
        <span>Request Details </span> <span class="font-shubuk">تفاصيل الطلب</span>
    </div>
    <div class="mt-2">
        <div class="flex justify-between mb-2"><span> Order status</span>
            <span class="font-shubuk">طبيعة الطلب
            </span>
        </div>

        <div class="grid grid-cols-1 gap-2 mt-1">
            <div class="flex items-center justify-between w-full mx-auto">
                <label for="urgent">Urgent </label>
                <div class="in-checkbox">
                    <input type="checkbox" name="urgencyType" value="urgent" id="urgent" data-id="justification"
                        class="subscribe">
                    <label for="urgent"></label>
                </div>
                <label for="urgent" class="font-shubuk"> عاجــــل</label>
            </div>

            <div class="flex items-center justify-between w-full mx-auto">
                <label for="normal">Normal</label>
                <div class="in-checkbox">
                    <input type="checkbox" name="urgencyType" value="normal" id="normal" data-id="justification"
                        class="subscribe" checked>
                    <label for="normal"> </label>
                </div>
                <label for="normal" class="font-shubuk">عــــادي</label>
            </div>
        </div>
    </div>
    <div id="justification" style="display: none">
        <div
            class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
            <span>Justification for the Urgent Request </span> <span class="font-shubuk">مبررات
                الطلب العاجل</span>
        </div>
        <div class="grid grid-cols-1 gap-4 mt-2">
            <div class="form-group">
                {{-- <label for="justificationForTheUrgentRequest">Justification for the Urgent Request</label> --}}
                <textarea class="in-input" id="justificationForTheUrgentRequest" name="justificationForTheUrgentRequest"
                    cols="2" row="2">{{ old('justificationForTheUrgentRequest', $data['justificationForTheUrgentRequest'] ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Requested Services </span> <span class="font-shubuk"> قائمة الخدمات</span>
    </div>

    <div class="mt-2">
        <div class="flex justify-between mb-2 text-[#8d1942] font-semibold">
            <span> Media Coverage Request:</span>
            <span class="font-shubuk">طبيعة الطلب
            </span>
        </div>
        <div class="grid grid-cols-3 gap-4 mt-2">
            @php
                $requestedService = $data['requestedService'] ?? []; // already an array
            @endphp
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="requestedService[]" value="Local" id="local"
                    {{ in_array('Local', $requestedService) ? 'checked' : '' }}>
                <label for="local" class="block"><span class="font-shubuk">محلية</span>
                    <br> Local </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="requestedService[]" value="International" id="international"
                    {{ in_array('International', $requestedService) ? 'checked' : '' }}>
                <label for="international" class="block"> <span class="font-shubuk">خارجية</span>
                    <br> International</label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="requestedService[]" value="Content Request" id="contentRequest"
                    {{ in_array('Content Request', $requestedService) ? 'checked' : '' }}>
                <label for="contentRequest" class="block"> <span class="font-shubuk">محتوى</span> <br> Content
                    Request
                </label>
            </div>
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Type of Participation </span> <span class="font-shubuk"> نوعية المشاركة</span>
    </div>

    <div class="mt-2">
        <div class="grid grid-cols-4 gap-4 mt-2">
            @php
                $participation = $data['participation'] ?? []; // already an array
            @endphp
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Training Workshop" id="TrainingWorkshop"
                    {{ in_array('Training Workshop', $participation) ? 'checked' : '' }}>
                <label for="TrainingWorkshop" class="block">
                    <span class="font-shubuk">ورشة تدربية</span><br> Training Workshop
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Trade Exhibition" id="TradeExhibition"
                    {{ in_array('Trade Exhibition', $participation) ? 'checked' : '' }}>
                <label for="TradeExhibition" class="block">
                    <span class="font-shubuk">معرض مهني</span><br> Trade Exhibition
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Conference" id="Conference"
                    {{ in_array('Conference', $participation) ? 'checked' : '' }}>
                <label for="Conference" class="block">
                    <span class="font-shubuk">مؤتمرات</span><br> Conference
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Panel Discussion" id="PanelDiscussion"
                    {{ in_array('Panel Discussion', $participation) ? 'checked' : '' }}>
                <label for="PanelDiscussion" class="block">
                    <span class="font-shubuk">جلسة نقاشية</span><br> Panel Discussion
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Meetings" id="Meetings"
                    {{ in_array('Meetings', $participation) ? 'checked' : '' }}>
                <label for="Meetings" class="block">
                    <span class="font-shubuk">اجتماعات</span><br> Meetings
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Public Event" id="PublicEvent"
                    {{ in_array('Public Event', $participation) ? 'checked' : '' }}>
                <label for="PublicEvent" class="block">
                    <span class="font-shubuk">فعالية جماهيرية</span><br> Public Event
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Signing Agreements" id="SigningAgreements"
                    {{ in_array('Signing Agreements', $participation) ? 'checked' : '' }}>
                <label for="SigningAgreements" class="block">
                    <span class="font-shubuk">توقيع اتفاقيات</span><br> Signing Agreements
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="participation[]" value="Launch or Inauguration Ceremony"
                    {{ in_array('Launch or Inauguration Ceremony', $participation) ? 'checked' : '' }}
                    id="LaunchInauguration">
                <label for="LaunchInauguration" class="block">
                    <span class="font-shubuk">حفل توقيع - تدشين</span><br> Launch or Inauguration Ceremony
                </label>
            </div>

            <!-- Other -->
            <div class="form-group col-span-4">
                <label for="participationOther" class="d-flex justify-content-between">
                    <span>Other: please specify</span>
                    <span class="font-shubuk">أخرى: يرجى التوضيح</span>
                </label>
                <textarea class="in-input" cols="2" rows="2" id="participationOther" name="participation[other]"
                    placeholder="Brief">{{ old('participation.other', $data['participation']['other'] ?? '') }}</textarea>

            </div>
        </div>
    </div>


    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Media Coverage Request </span> <span class="font-shubuk"> طلب تغطية إعلامية</span>
    </div>
    <div class="mt-4">
        <div class="flex justify-between mb-2 text-[#8d1942] font-semibold"><span> Request Details for the media
                coverage:</span>
            <span class="font-shubuk"> :معلومات عن طلب التغطية الإعلامية
            </span>
        </div>
        <div class="grid grid-cols-1 gap-4 my-4">
            <!-- Event Name -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="eventName" class="whitespace-nowrap col-span-2">Event Name</label>
                <input type="text" class="in-input w-full col-span-4" id="eventName"
                    name="mediaCoverage[EventName]" placeholder=""
                    value="{{ old('mediaCoverage.EventName', $data['mediaCoverage']['EventName'] ?? '') }}">
                <label for="eventName" class="font-shubuk col-span-2 text-right">أسم الحدث</label>
            </div>

            <!-- Event Date -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="eventDate" class="whitespace-nowrap col-span-2">Event Date</label>
                <input type="date" class="in-input w-full col-span-4" id="eventDate"
                    name="mediaCoverage[EventDate]" placeholder=""
                    value="{{ old('mediaCoverage.EventDate', $data['mediaCoverage']['EventDate'] ?? '') }}">
                <label for="eventDate" class="font-shubuk text-right col-span-2">تاريخ الحدث</label>
            </div>

            <!-- Event Time -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="eventTime" class="whitespace-nowrap col-span-2">Event Time</label>
                <input type="time" class="in-input w-full col-span-4" id="eventTime"
                    name="mediaCoverage[EventTime]" placeholder=""
                    value="{{ old('mediaCoverage.EventTime', $data['mediaCoverage']['EventTime'] ?? '') }}">
                <label for="eventTime" class="font-shubuk text-right col-span-2">وقت الحدث</label>
            </div>

            <!-- Event Location -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="eventLocation" class="col-span-2">Event Location</label>
                <input type="text" class="in-input w-full col-span-4" id="eventLocation"
                    name="mediaCoverage[EventLocation]" placeholder=""
                    value="{{ old('mediaCoverage.EventLocation', $data['mediaCoverage']['EventLocation'] ?? '') }}">
                <label for="eventLocation" class="font-shubuk text-right col-span-2">موقع الحدث</label>
            </div>

            <!-- Event Description -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="eventDescription" class="col-span-2">Event Description</label>
                <input type="text" class="in-input w-full col-span-4" id="eventDescription"
                    name="mediaCoverage[EventDescription]" placeholder=""
                    value="{{ old('mediaCoverage.EventDescription', $data['mediaCoverage']['EventDescription'] ?? '') }}">
                <label for="eventDescription" class="font-shubuk text-right col-span-2">وصف الحدث</label>
            </div>

            <!-- Attendees Names -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="eventAttendees" class="col-span-2">Names of attendees from the company</label>
                <input type="text" class="in-input w-full col-span-4" id="eventAttendees"
                    name="mediaCoverage[EventAttendees]" placeholder=""
                    value="{{ old('mediaCoverage.EventAttendees', $data['mediaCoverage']['EventAttendees'] ?? '') }}">
                <label for="eventAttendees" class="font-shubuk text-right col-span-2">أسماء الحضور من
                    الشركة</label>
            </div>

            <!-- Additional Details / Notes -->
            <div class="grid grid-cols-1 gap-4 w-full items-center">
                <label for="eventNotes" class="col-span-1">Additional Notes / Description</label>
                <textarea id="eventNotes" name="mediaCoverage[EventDesc]" class="in-input w-full" rows="4"
                    placeholder="Enter details here..." value="">{{ old('mediaCoverage.EventDesc', $data['mediaCoverage']['EventDesc'] ?? '') }}</textarea>
            </div>
        </div>


        <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4"><span> Contact Details of the
                Organizing Body</span>
            <span class="font-shubuk"> :معلومات عن طلب التغطية الإعلامية
            </span>
        </div>
        <div class="grid grid-cols-1 gap-4 my-4">
            <!-- Name of the entity -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="entityName" class="whitespace-nowrap col-span-2">Name of the entity</label>
                <input type="text" class="in-input w-full col-span-4" id="entityName"
                    name="mediaCoverageContact[entity]" placeholder=""
                    value="{{ old('mediaCoverageContact.entity', $data['mediaCoverageContact']['entity'] ?? '') }}">
                <label for="entityName" class="font-shubuk col-span-2 text-right">اسم الجهة</label>
            </div>

            <!-- Applicant Name -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="applicantName" class="whitespace-nowrap col-span-2">Applicant Name</label>
                <input type="text" class="in-input w-full col-span-4" id="applicantName"
                    name="mediaCoverageContact[name]" placeholder=""
                    value="{{ old('mediaCoverageContact.name', $data['mediaCoverageContact']['name'] ?? '') }}">
                <label for="applicantName" class="font-shubuk text-right col-span-2">الاسم</label>
            </div>

            <!-- Job Title -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="jobTitle" class="whitespace-nowrap col-span-2">Job Title</label>
                <input type="text" class="in-input w-full col-span-4" id="jobTitle"
                    name="mediaCoverageContact[Title]" placeholder=""
                    value="{{ old('mediaCoverageContact.Title', $data['mediaCoverageContact']['Title'] ?? '') }}">
                <label for="jobTitle" class="font-shubuk text-right col-span-2">المسمى الوظيفي</label>
            </div>

            <!-- Department -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="department" class="col-span-2">Department</label>
                <input type="text" class="in-input w-full col-span-4" id="department"
                    name="mediaCoverageContact[department]" placeholder=""
                    value="{{ old('mediaCoverageContact.department', $data['mediaCoverageContact']['department'] ?? '') }}">
                <label for="department" class="font-shubuk text-right col-span-2">الإدارة</label>
            </div>

            <!-- Phone Number -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="phoneNumber" class="col-span-2">Phone Number</label>
                <input type="text" class="in-input w-full col-span-4" id="phoneNumber"
                    name="mediaCoverageContact[Phone]" placeholder=""
                    value="{{ old('mediaCoverageContact.Phone', $data['mediaCoverageContact']['Phone'] ?? '') }}">
                <label for="phoneNumber" class="font-shubuk text-right col-span-2">رقم الهاتف</label>
            </div>

            <!-- Email Address -->
            <div class="grid grid-cols-8 gap-4 w-full items-center">
                <label for="emailAddress" class="col-span-2">Email Address</label>
                <input type="email" class="in-input w-full col-span-4" id="emailAddress"
                    name="mediaCoverageContact[email]" placeholder=""
                    value="{{ old('mediaCoverageContact.email', $data['mediaCoverageContact']['email'] ?? '') }}">
                <label for="emailAddress" class="font-shubuk text-right col-span-2">البريد</label>
            </div>
        </div>

    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Type of Media Coverage </span> <span class="font-shubuk"> نوع التغطية الإعلامي ة</span>
    </div>
    <div class="grid grid-cols-3 gap-4 mt-2" dir="rtl">
        @php
            $mediaCoverageType = $data['mediaCoverageType'] ?? []; // already an array
        @endphp

        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="mediaCoverageType[]" value="Photography" id="photography"
                {{ in_array('Photography', $mediaCoverageType) ? 'checked' : '' }}>
            <label for="photography" class="block">
                <span class="font-shubuk">تصوير فوتوغرافي</span><br> Photography
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="mediaCoverageType[]" value="Videography" id="videography"
                {{ in_array('Videography', $mediaCoverageType) ? 'checked' : '' }}>
            <label for="videography" class="block">
                <span class="font-shubuk">تصوير فيديو</span><br> Videography
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="mediaCoverageType[]" value="All resources" id="allResources"
                {{ in_array('All resources', $mediaCoverageType) ? 'checked' : '' }}>
            <label for="allResources" class="block">
                <span class="font-shubuk">جميع ماورد</span><br> All resources
            </label>
        </div>
    </div>


    <div class="border border-gray-500 rounded-md p-4 mt-4 bg-gray-50">
        <div class="flex justify-between gap-2 items-center">
            <div class="text-[#8d1942] font-semibold">Are there any interviews</div>

            <div>
                <label for="interviewNo" class="block font-semibold">
                    <span class="font-shubuk">لا</span>
                    <input type="radio" id="interviewNo" name="mediaCoverageinterviews" value="no"
                        {{ old('mediaCoverageinterviews', $data['mediaCoverageinterviews'] ?? '') === 'no' ? 'checked' : '' }}>
                    No
                </label>
            </div>
            <div>
                <label for="interviewYes" class="block font-semibold">
                    <span class="font-shubuk">نعم</span>
                    <input type="radio" id="interviewYes" name="mediaCoverageinterviews" value="yes"
                        {{ old('mediaCoverageinterviews', $data['mediaCoverageinterviews'] ?? '') === 'yes' ? 'checked' : '' }}>
                    Yes
                </label>
            </div>

            <div class="text-[#8d1942] font-semibold font-shubuk">توجد مقابلات</div>
        </div>
    </div>


    <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4"><span> Please fill in the following
            details in both languages (Arabic & English)</span>
        <span class="font-shubuk">(يرجى تعبئة التفاصيل التالية باللغتين (عربي، إنجليزي))</span>
    </div>
    <div class="grid grid-cols-1 gap-4 my-4">
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="entityName" class="whitespace-nowrap col-span-2">Name of the entity</label>
            <input type="text" class="in-input w-full col-span-4" id="entityName"
                name="mediaCoveragetype[entity]" placeholder=""
                value="{{ old('mediaCoveragetype.entity', $data['mediaCoveragetype']['entity'] ?? '') }}">
            <label for="entityName" class="font-shubuk col-span-2 text-right"> اسم الجهة </label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantName" class="whitespace-nowrap col-span-2">Applicant name</label>
            <input type="text" class="in-input w-full col-span-4" id="applicantName"
                name="mediaCoveragetype[name]" placeholder=""
                value="{{ old('mediaCoveragetype.name', $data['mediaCoveragetype']['name'] ?? '') }}">
            <label for="applicantName" class="font-shubuk text-right col-span-2"> الاسم</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="jobTitle" class="whitespace-nowrap col-span-2">Job Title</label>
            <input type="text" class="in-input w-full col-span-4" id="jobTitle" name="mediaCoveragetype[title]"
                value="{{ old('mediaCoveragetype.title', $data['mediaCoveragetype']['title'] ?? '') }}"
                placeholder="">
            <label for="jobTitle" class="font-shubuk text-right col-span-2">المسمى الوظيفي</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="departmentName" class="col-span-2">Department</label>
            <input type="text" class="in-input w-full col-span-4" id="departmentName"
                name="mediaCoveragetype[department]" placeholder=""
                value="{{ old('mediaCoveragetype.department', $data['mediaCoveragetype']['department'] ?? '') }}">
            <label for="departmentName" class="font-shubuk text-right col-span-2">الإدارة</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="phoneNumber" class="col-span-2">Phone Number</label>
            <input type="text" class="in-input w-full col-span-4" id="phoneNumber"
                name="mediaCoveragetype[phone]" placeholder=""
                value="{{ old('mediaCoveragetype.phone', $data['mediaCoveragetype']['phone'] ?? '') }}">
            <label for="phoneNumber" class="font-shubuk text-right col-span-2">رقم الهاتف</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="emailAddress" class="col-span-2">Email Address</label>
            <input type="text" class="in-input w-full col-span-4" id="emailAddress"
                name="mediaCoveragetype[email]" placeholder=""
                value="{{ old('mediaCoveragetype.email', $data['mediaCoveragetype']['email'] ?? '') }}">
            <label for="emailAddress" class="font-shubuk text-right col-span-2">الﺒﺮ يد</label>
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Media Coverage Outside the Country </span> <span class="font-shubuk"> طلب تغطية إعلامية خارجية</span>
    </div>
    <div class="  py-2 text-md rounded-md text-[#8d1942] flex items-center justify-between gap-4">
        <span class="font-semibold">
            In case the media coverage will take place outside the
            country, please fill in the following information to
            ensure proper coordination and preparation
        </span>
        <span class="font-shubuk text-right font-semibold">
            في حال كانت التغطية الإعلامية خارج حدود الدولة، نرجو
            التكرم بتعبئة البيانات التالية لضمان التنسيق المبكر
            والتجهﻴﺰات اللازمة:
        </span>
    </div>
    <div class="grid grid-cols-1 gap-4 my-4">
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantName" class="whitespace-nowrap col-span-2">Event Name </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantName"
                name="mediaCoverageOutsideEvent[name]" placeholder=""
                value="{{ old('mediaCoverageOutsideEvent.name', $data['mediaCoverageOutsideEvent']['name'] ?? '') }}">
            <label for="applicantName" class="font-shubuk col-span-2 text-right"> أسم الحدث </label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantContactNumber" class="whitespace-nowrap col-span-2">Event Date
            </label>
            <input type="date" class="in-input w-full col-span-4" id="applicantContactNumber"
                name="mediaCoverageOutsideEvent[date]" placeholder=" "
                value="{{ old('mediaCoverageOutsideEvent.date', $data['mediaCoverageOutsideEvent']['date'] ?? '') }}">
            <label for="applicantContactNumber" class="font-shubuk text-right col-span-2"> تاريخ الحدث</label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantEmail" class="whitespace-nowrap col-span-2">Event Description </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantEmail"
                name="mediaCoverageOutsideEvent[desc]" placeholder=" "
                value="{{ old('mediaCoverageOutsideEvent.desc', $data['mediaCoverageOutsideEvent']['desc'] ?? '') }}">
            <label for="" class="font-shubuk text-right col-span-2">وصف الحدث</label>
        </div>
    </div>
    <div class="  py-2 text-md rounded-md text-[#8d1942] flex items-center justify-between gap-4">
        <span class="font-semibold">
            Country where the coverage will take place
        </span>
        <span class="font-shubuk text-right font-semibold"> الدولة الﺘﻲ ستتم فيها التغطية
        </span>
    </div>
    <div class="grid grid-cols-1 gap-4 w-full items-center">
        <textarea name="mediaCoverageOutsideEvent[attendees]" id="" class="in-input">{{ old('mediaCoverageOutsideEvent.attendees', $data['mediaCoverageOutsideEvent']['attendees'] ?? '') }}
        </textarea>
    </div>
    <div class="  py-2 text-md rounded-md text-[#8d1942] flex items-center justify-between gap-4">
        <span class="font-semibold">
            Names of attendees from the company
        </span>
        <span class="font-shubuk text-right font-semibold"> بيانات الشخص المعﻨﻲ بالتواصل من قبل الﺸﺮكة
        </span>
    </div>
    <div class="grid grid-cols-1 gap-4 my-4">

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantContactNumber" class="whitespace-nowrap col-span-2">Applicant name
            </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantContactNumber"
                name="mediaCoverageOutsideAttend[name]" placeholder=" "
                value="{{ old('mediaCoverageOutsideAttend.name', $data['mediaCoverageOutsideAttend']['name'] ?? '') }}">
            <label for="applicantContactNumber" class="font-shubuk text-right col-span-2"> الاسم</label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantEmail" class="whitespace-nowrap col-span-2">Job Title </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantEmail"
                name="mediaCoverageOutsideAttend[title]" placeholder=" "
                value="{{ old('mediaCoverageOutsideAttend.title', $data['mediaCoverageOutsideAttend']['title'] ?? '') }}">
            <label for="" class="font-shubuk text-right col-span-2">المسمى الوظيفي</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="department" class="col-span-2">Phone Number</label>
            <input type="text" class="in-input w-full col-span-4" id="department"
                name="mediaCoverageOutsideAttend[phone]" placeholder=" "
                value="{{ old('mediaCoverageOutsideAttend.phone', $data['mediaCoverageOutsideAttend']['phone'] ?? '') }}">
            <label for="department" class="font-shubuk text-right col-span-2">رقم الهاتف</label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="department" class="col-span-2">Email Address</label>
            <input type="text" class="in-input w-full col-span-4" id="department"
                name="mediaCoverageOutsideAttend[email]" placeholder=""
                value="{{ old('mediaCoverageOutsideAttend.email', $data['mediaCoverageOutsideAttend']['email'] ?? '') }}">
            <label for="department" class="font-shubuk text-right col-span-2">الﺒﺮ يد</label>
        </div>
    </div>

    <div class="  py-2 text-md rounded-md text-[#8d1942] flex items-center justify-between gap-4">
        <span class="font-semibold">
            Travel and assignment dates
        </span>
        <span class="font-shubuk text-right font-semibold"> تاريخ السفر والمهمة
        </span>
    </div>
    <div class="grid grid-cols-2 gap-4 text-left ">
        <div>
            <div class=" col-span-2 mt-2 flex form-group">
                <label for="mediaCoverageOutsideTravelFrom" class="flex justify-between"><span>From:</span>
                    <span class="font-shubuk">إلى تاريخ:</span></label>
                <input type="date" class="in-input w-full" id="mediaCoverageOutsideTravelFrom"
                    name="mediaCoverageOutsideTravel[From]"
                    value="{{ old('mediaCoverageOutsideTravel.From', $data['mediaCoverageOutsideTravel']['From'] ?? '') }}">
            </div>
        </div>

        <div class="form-group mt-2">
            <label for="mediaCoverageOutsideTravelto" class="flex justify-between"><span>To:</span>
                <span class="font-shubuk">من تاريخ:</span></label>
            <input type="date" class="in-input" id="mediaCoverageOutsideTravelto"
                name="mediaCoverageOutsideTravel[to]"
                value="{{ old('mediaCoverageOutsideTravel.to', $data['mediaCoverageOutsideTravel']['to'] ?? '') }}">
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Type of Coverage </span> <span class="font-shubuk"> طبيعة التغطي ة</span>
    </div>
    <div class="grid grid-cols-3 gap-4 text-left mt-2">
        <div class="border border-[#8d1942] p-2">
            <div class="flex justify-between">
                <span>Other: please specify</span>
                <span class="font-shubuk">أخرى: يرجى التوضيح</span>
            </div>
            <textarea name="mediaCoverageOutsideType[Other]" class="w-full p-2">{{ old('mediaCoverageOutsideType.Other', $data['mediaCoverageOutsideType']['Other'] ?? '') }}
            </textarea>
        </div>

        <div class="grid grid-cols-2 gap-4 col-span-2 text-right">
            @php
                $mediaCoverageOutsideType = $data['mediaCoverageOutsideType'] ?? []; // already an array
            @endphp

            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="mediaCoverageOutsideType[]" value="Photography" id="mediaPhotography"
                    {{ in_array('Photography', $mediaCoverageOutsideType) ? 'checked' : '' }}>
                <label for="mediaPhotography" class="block">
                    <span class="font-shubuk">تصوير فوتوغرافي</span><br>Photography
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="mediaCoverageOutsideType[]" value="Videography" id="mediaVideography"
                    {{ in_array('Videography', $mediaCoverageOutsideType) ? 'checked' : '' }}>
                <label for="mediaVideography" class="block">
                    <span class="font-shubuk">تصوير فيديو</span><br>Videography
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="mediaCoverageOutsideType[]" value="Field Reports"
                    id="mediaFieldReports"
                    {{ in_array('Field Reports', $mediaCoverageOutsideType) ? 'checked' : '' }}>
                <label for="mediaFieldReports" class="block">
                    <span class="font-shubuk">تقارير ميدانية</span><br>Field Reports
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="mediaCoverageOutsideType[]" value="Live Broadcast"
                    id="mediaLiveBroadcast"
                    {{ in_array('Live Broadcast', $mediaCoverageOutsideType) ? 'checked' : '' }}>
                <label for="mediaLiveBroadcast" class="block">
                    <span class="font-shubuk">بث مباشر</span><br>Live Broadcast
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-col items-center text-center mt-6 p-4 bg-gray-50">
        <div class="font-semibold font-shubuk text-[#8d1942]">ق تصوير من الدولة المستضيفة ؟ 􀈝 هل يتطلب التعاون مع
            فر</div>
        <div class="font-semibold text-[#8d1942]">Is cooperation with a local media/production team in the host
            country required?</div>

        <div class="flex items-normal gap-6 mt-4">
            <div class="flex   justify-between w-full mx-auto gap-1">
                <label for="MCOno">No </label>
                <div class="in-checkbox">
                    <input type="checkbox" name="mediaCoverageOutsideLocal" value="no" id="MCOno"
                        data-id="mcoLocal" class="mco"
                        {{ old('mediaCoverageOutsideLocal', $data['mediaCoverageOutsideLocal'] ?? '') === 'no' ? 'checked' : '' }}>
                    <label for="MCOno"></label>
                </div>
                <label for="MCOno" class="font-shubuk"> لا</label>
            </div>

            <div class="flex  justify-between w-full mx-auto gap-1">
                <label for="normal">Yes</label>
                <div class="in-checkbox">
                    <input type="checkbox" name="mediaCoverageOutsideLocal" value="yes" id="MCOyes"
                        data-id="mcoLocal" class="mco"
                        {{ old('mediaCoverageOutsideLocal', $data['mediaCoverageOutsideLocal'] ?? '') === 'yes' ? 'checked' : '' }}>
                    <label for="MCOyes"> </label>
                </div>
                <label for="MCOyes" class="font-shubuk">نعم</label>
            </div>
        </div>
        <div class=" py-2 text-md rounded-md flex items-center justify-between gap-4">
            <span class="font-semibold">
                If "Yes", please specify the type of support needed
            </span>
            <span class="font-shubuk text-right font-semibold"> في حال "نعم"، يرجى توضيح نوع الدعم المطلوب
            </span>
        </div>
        <div class="grid grid-cols-1 gap-4 w-full items-center" id="mcoLocal">
            <textarea name="mediaCoverageOutsideDesc" id="mediaCoverageOutsideDesc" class="in-input">
                {{ old('mediaCoverageOutsideDesc', $data['mediaCoverageOutsideDesc'] ?? '') }}
            </textarea>
        </div>
    </div>

    <div class="flex flex-col items-center text-center mt-6 p-4 bg-gray-50">
        <div class="font-semibold font-shubuk text-[#8d1942]">ح إعلامية في الدولة المستضيفة؟ 􀈝 هل يتطلب إصدار تصار
        </div>
        <div class="font-semibold text-[#8d1942]">Are media permits required in the host country?</div>

        <div class="flex items-normal gap-6 mt-4">
            <div class="flex   justify-between w-full mx-auto gap-1">
                <label for="urgent">No </label>
                <div class="in-checkbox">
                    <input type="checkbox" name="mediaCoverageOutsideMedia" value="no" id="mediano"
                        data-id="mcoMedia" class="mcom"
                        {{ old('mediaCoverageOutsideMedia', $data['mediaCoverageOutsideMedia'] ?? '') === 'no' ? 'checked' : '' }}>
                    <label for="mediano"></label>
                </div>
                <label for="mediano" class="font-shubuk"> لا</label>
            </div>

            <div class="flex   justify-between w-full mx-auto gap-1">
                <label for="normal">Yes</label>
                <div class="in-checkbox">
                    <input type="checkbox" name="mediaCoverageOutsideMedia" value="yes" id="mediayes"
                        data-id="mcoMedia" class="mcom"
                        {{ old('mediaCoverageOutsideMedia', $data['mediaCoverageOutsideMedia'] ?? '') === 'yes' ? 'checked' : '' }}>
                    <label for="mediayes"> </label>
                </div>
                <label for="mediayesyes" class="font-shubuk">نعم</label>
            </div>
        </div>
        <div class="py-2 text-md rounded-md flex items-center justify-center flex-col gap-1">
            <span class="font-semibold">
                Please provide any additional information or special requirements for international coordination (if
                any)
            </span>
            <span class="font-shubuk text-right font-semibold">يرجى تزويدنا بأي تفاصيل أو متطلبات خاصة بالتنسيق
                الدولي (إن وُجدت)
            </span>
        </div>
        <div class="grid grid-cols-1 gap-4 w-full items-center">
            <textarea name="mediaCoverageOutsideMediaDes" id="mediaCoverageOutsideMediaDes" class="in-input">
                {{ old('mediaCoverageOutsideMediaDes', $data['mediaCoverageOutsideMediaDes'] ?? '') }}
            </textarea>
        </div>
    </div>

    <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4"><span> Contact details of the
            organizing party in the host country (if available)</span>
        <span class="font-shubuk">تفاصيل التواصل مع الجهة المنظمة في الدولة المستضيفة</span>
    </div>
    <div class="grid grid-cols-1 gap-4 my-4">
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantName" class="whitespace-nowrap col-span-2">Name of the entity </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantName"
                name="mediaCoverageOutsideContact[entity]" placeholder=""
                value="{{ old('mediaCoverageOutsideContact.entity', $data['mediaCoverageOutsideContact']['entity'] ?? '') }}">
            <label for="applicantName" class="font-shubuk col-span-2 text-right"> اسم الجهة </label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantContactNumber" class="whitespace-nowrap col-span-2">Applicant name
            </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantContactNumber"
                name="mediaCoverageOutsideContact[name]" placeholder=" "
                value="{{ old('mediaCoverageOutsideContact.name', $data['mediaCoverageOutsideContact']['name'] ?? '') }}">
            <label for="applicantContactNumber" class="font-shubuk text-right col-span-2"> الاسم</label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantEmail" class="whitespace-nowrap col-span-2">Job Title </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantEmail"
                name="mediaCoverageOutsideContact[title]" placeholder=" "
                value="{{ old('mediaCoverageOutsideContact.title', $data['mediaCoverageOutsideContact']['title'] ?? '') }}">
            <label for="" class="font-shubuk text-right col-span-2">المسمى الوظيفي</label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="department" class="col-span-2">Phone Number</label>
            <input type="text" class="in-input w-full col-span-4" id="department"
                name="mediaCoverageOutsideContact[phone]" placeholder=" "
                value="{{ old('mediaCoverageOutsideContact.phone', $data['mediaCoverageOutsideContact']['phone'] ?? '') }}">
            <label for="department" class="font-shubuk text-right col-span-2">رقم الهاتف</label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="department" class="col-span-2">Email Address</label>
            <input type="text" class="in-input w-full col-span-4" id="department"
                name="mediaCoverageOutsideContact[department]" placeholder=" "
                value="{{ old('mediaCoverageOutsideContact.department', $data['mediaCoverageOutsideContact']['department'] ?? '') }}">
            <label for="department" class="font-shubuk text-right col-span-2">الﺒﺮ يد</label>
        </div>
    </div>

    <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4"><span> Details of the hosting
            delegation to be included in the media coverage</span>
        <span class="font-shubuk">بيانات الوفد المستضيف المراد إدراجهم في التغطية الاعلامية</span>
    </div>
    <div class="grid grid-cols-1 gap-4 my-4">
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantName" class="whitespace-nowrap col-span-2">Full Name </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantName"
                name="mediaCoverageOutsideHosting[name]" placeholder=""
                value="{{ old('mediaCoverageOutsideHosting.name', $data['mediaCoverageOutsideHosting']['name'] ?? '') }}">
            <label for="applicantName" class="font-shubuk col-span-2 text-right"> الاسم الكام ل </label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantContactNumber" class="whitespace-nowrap col-span-2">Job Title
            </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantContactNumber"
                name="mediaCoverageOutsideHosting[job]" placeholder=" "
                value="{{ old('mediaCoverageOutsideHosting.job', $data['mediaCoverageOutsideHosting']['job'] ?? '') }}">
            <label for="applicantContactNumber" class="font-shubuk text-right col-span-2"> المسمى الوظيفي</label>
        </div>
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="applicantEmail" class="whitespace-nowrap col-span-2">Title </label>
            <input type="text" class="in-input w-full col-span-4" id="applicantEmail"
                name="mediaCoverageOutsideHosting[title]" placeholder=" "
                value="{{ old('mediaCoverageOutsideHosting.title', $data['mediaCoverageOutsideHosting']['title'] ?? '') }}">
            <label for="" class="font-shubuk text-right col-span-2">اللقب</label>
        </div>

    </div>
    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Content Request </span> <span class="font-shubuk">طلب محتو ى</span>
    </div>
    <div class="grid grid-cols-1 gap-4 my-4">
        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="newRequest" class="whitespace-nowrap col-span-2">New Request</label>
            <input type="text" class="in-input w-full col-span-4" id="newRequest" name="contentRequest[request]"
                placeholder="" value="{{ old('contentRequest.request', $data['contentRequest']['request'] ?? '') }}">
            <label for="newRequest" class="font-shubuk col-span-2 text-right">طلب جديد</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="modifyRequest" class="whitespace-nowrap col-span-2">Request to Modify Existing
                Content</label>
            <input type="text" class="in-input w-full col-span-4" id="modifyRequest"
                name="contentRequest[content]" placeholder=""
                value="{{ old('contentRequest.content', $data['contentRequest']['content'] ?? '') }}">
            <label for="modifyRequest" class="font-shubuk text-right col-span-2">طلب تعديل على محتوى سابق</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="prevRequestNumber" class="whitespace-nowrap col-span-2">Previous Request Number</label>
            <input type="text" class="in-input w-full col-span-4" id="prevRequestNumber"
                name="contentRequest[prevReq]" placeholder=""
                value="{{ old('contentRequest.prevReq', $data['contentRequest']['prevReq'] ?? '') }}">
            <label for="prevRequestNumber" class="font-shubuk text-right col-span-2">رقم الطلب السابق</label>
        </div>

        <div class="grid grid-cols-8 gap-4 w-full items-center">
            <label for="deliveryDate" class="whitespace-nowrap col-span-2">Delivery Date</label>
            <input type="date" class="in-input w-full col-span-4" id="deliveryDate"
                name="contentRequest[delivery]" placeholder=""
                value="{{ old('contentRequest.delivery', $data['contentRequest']['delivery'] ?? '') }}">
            <label for="deliveryDate" class="font-shubuk text-right col-span-2">تاريخ التسليم</label>
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Content Request </span> <span class="font-shubuk">نوع المحتو ى</span>
    </div>
    <div class="flex items-center justify-between gap-4">
        <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4">Presentations</div>
        <div class="grid grid-cols-3 gap-6 col-span-2 text-right">
            @php
                $contentRequestPresentation = $data['contentRequestPresentation'] ?? []; // already an array
            @endphp

            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="contentRequestPresentation[]" value="Arabic" id="presentationArabic"
                    {{ in_array('Arabic', $contentRequestPresentation) ? 'checked' : '' }}>
                <label for="presentationArabic" class="block"><span class="font-shubuk">عربي</span><br> Arabic
                </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="contentRequestPresentation[]" value="English" id="presentationEnglish"
                    {{ in_array('English', $contentRequestPresentation) ? 'checked' : '' }}>
                <label for="presentationEnglish" class="block"><span class="font-shubuk">انجلﻴﺰي</span><br>
                    English </label>
            </div>
            <div class="in-checkbox ch-ar">
                <input type="checkbox" name="contentRequestPresentation[]" value="Bilingual"
                    id="presentationBilingual"
                    {{ in_array('Bilingual', $contentRequestPresentation) ? 'checked' : '' }}>
                <label for="presentationBilingual" class="block"><span
                        class="font-shubuk">باللغتﻴﻦ</span><br>Bilingual </label>
            </div>
        </div>
        <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4 font-shubuk">عروض تقديمية</div>
    </div>

    <div class="grid grid-cols-4 gap-4 col-span-2 text-right mt-4">
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPresentation[]" value="About the Company"
                id="presentationCompany"
                {{ in_array('About the Company', $contentRequestPresentation) ? 'checked' : '' }}>
            <label for="presentationCompany" class="block"><span class="font-shubuk">عن الﺸﺮكة</span><br> About
                the Company </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPresentation[]" value="Promotional Service Presentation"
                id="presentationPromo"
                {{ in_array('Promotional Service Presentation', $contentRequestPresentation) ? 'checked' : '' }}>
            <label for="presentationPromo" class="block"><span class="font-shubuk">عرض ترويجي للخدمات</span><br>
                Promotional Service Presentation </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPresentation[]" value="About the Programs"
                id="presentationPrograms"
                {{ in_array('About the Programs', $contentRequestPresentation) ? 'checked' : '' }}>
            <label for="presentationPrograms" class="block"><span class="font-shubuk">عن الﺒﺮامج</span><br>
                About the Programs </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPresentation[]" value="Internal Presentation for Employees"
                id="presentationInternal"
                {{ in_array('Internal Presentation for Employees', $contentRequestPresentation) ? 'checked' : '' }}>
            <label for="presentationInternal" class="block"><span class="font-shubuk">عرض تقديمي
                    داخلي</span><br> Internal Presentation for Employees </label>
        </div>

        <div class="col-span-4">
            <div class="py-2 text-md rounded-md flex items-center justify-between gap-4">
                <span>Other: please specify</span>
                <span class="font-shubuk text-right">أخرى: يرجى التوضيح</span>
            </div>
            <div class="w-full">
                <textarea name="contentRequestPresentation[desc]" class="in-input w-full">
                    {{ old('contentRequestPresentation.desc', $data['contentRequestPresentation']['desc'] ?? '') }}
                </textarea>
            </div>
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Content Request </span> <span class="font-shubuk">نوع المحتو ى</span>
    </div>
    <div class="flex items-center justify-between gap-4">
        <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4">Printed Materials and Publications
        </div>

        <div class="flex justify-between mb-2 text-[#8d1942] font-semibold mt-4 font-shubuk"> مطبوعات ومنشورات
        </div>
    </div>
    <div class="grid grid-cols-3 gap-4 col-span-2 text-right mt-4">
        @php
            $contentRequestPrint = $data['contentRequestPrint'] ?? []; // already an array
        @endphp
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Printed Brochure" id="printBrochure"
                {{ in_array('Printed Brochure', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printBrochure" class="block"><span class="font-shubuk">كتيب ورقي</span><br> Printed
                Brochure </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Flyer" id="printFlyer"
                {{ in_array('Flyer', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printFlyer" class="block"><span class="font-shubuk">ملصقات إعلانية(فلاير)</span><br>
                Flyer </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Posters" id="printPosters"
                {{ in_array('Posters', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printPosters" class="block"><span class="font-shubuk">نﺸﺮة إعلانية</span><br> Posters
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Backdrop" id="printBackdrop"
                {{ in_array('Backdrop', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printBackdrop" class="block"><span class="font-shubuk">خلفية (بانر)</span><br> Backdrop
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Popup" id="printPopup"
                {{ in_array('Popup', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printPopup" class="block"><span class="font-shubuk">خلفية (بوب-آب)</span><br> Popup
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Roll-up Banner" id="printRollup"
                {{ in_array('Roll-up Banner', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printRollup" class="block"><span class="font-shubuk">(ل-آب )</span><br> Roll-up Banner
            </label>
        </div>

        <div class="col-span-3">
            <div class="py-2 text-md rounded-md flex items-center justify-between gap-4">
                <span>Other: please specify</span>
                <span class="font-shubuk text-right">أخرى: يرجى التوضيح</span>
            </div>
            <div class="w-full">
                <textarea name="contentRequestPrintDesc" class="in-input w-full">
                    {{ old('contentRequestPrintDesc', $data['contentRequestPrintDesc'] ?? '') }}
                </textarea>
            </div>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Posters" id="printPosters"
                {{ in_array('Posters', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printPosters" class="block">
                <span class="font-shubuk">نﺸﺮة إعلانية</span><br> Posters
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Backdrop" id="printBackdrop"
                {{ in_array('Backdrop', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printBackdrop" class="block">
                <span class="font-shubuk">خلفية (بانر)</span><br> Backdrop
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Popup" id="printPopup"
                {{ in_array('Popup', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printPopup" class="block">
                <span class="font-shubuk">خلفية (بوب-آب)</span><br> Popup
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestPrint[]" value="Roll-up Banner" id="printRollup"
                {{ in_array('Roll-up Banner', $contentRequestPrint) ? 'checked' : '' }}>
            <label for="printRollup" class="block">
                <span class="font-shubuk">(ل-آب )</span><br> Roll-up Banner
            </label>
        </div>

    </div>
    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Services on Existing Content </span> <span class="font-shubuk">خدمات على محتوى موجود مسبقاَ</span>
    </div>
    <div class="grid grid-cols-3 gap-4 col-span-2 text-right mt-4">
        @php
            $contentRequestExisting = $data['contentRequestExisting'] ?? []; // already an array
        @endphp
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestExisting[]" value="Language Proofreading"
                id="existingProofreading"
                {{ in_array('Language Proofreading', $contentRequestExisting) ? 'checked' : '' }}>
            <label for="existingProofreading" class="block">
                <span class="font-shubuk">تدقيق لغوي</span><br> Language Proofreading
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestExisting[]" value="Rewriting" id="existingRewriting"
                {{ in_array('Rewriting', $contentRequestExisting) ? 'checked' : '' }}>
            <label for="existingRewriting" class="block">
                <span class="font-shubuk">إعادة صياغة</span><br> Rewriting
            </label>
        </div>
        <div class="in-checkbox ch-ar">
            <input type="checkbox" name="contentRequestExisting[]" value="Editing" id="existingEditing"
                {{ in_array('Editing', $contentRequestExisting) ? 'checked' : '' }}>
            <label for="existingEditing" class="block">
                <span class="font-shubuk">نﺸﺮة إعلانية</span><br> تحرير
            </label>
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md text-white flex items-center justify-between gap-2">
        <span>Requesting department approval </span> <span class="font-shubuk">اعتماد الإدارة
            الطالبة</span>
    </div>

    <div class="grid grid-cols-2 gap-4 mt-2">
        <div class="grid grid-cols-3 col-span-2 justify-between items-center">
            <label for="termsAndConditions">All terms have been read below </label>
            <div class=" mx-auto">
                <label for="termsAndConditions"> </label>
                <input type="checkbox" class="in-input" id="termsAndConditions" name="termsAndConditions"
                    {{ old('termsAndConditions', $data['termsAndConditions'] ?? '') === 1 ? 'checked' : '' }}>
            </div>

            <label for="new" class="text-right font-shubuk"> تم قراءة جميع الشروط أدناه
            </label>
        </div>

        <div class="border border-[#8d1942] rounded-md p-4">
            <div class="mb-4">Signature - <span class="font-shubuk">التوقيع</span></div>
            <button type="button" class="clear-btn" data-target="signature-pad-3">Clear</button>
            <canvas id="signature-pad-3" width="400" height="150" style="border:1px solid #ccc;"></canvas>
            <input type="hidden" name="departmentManager[signature]" id="managerSignature">
        </div>
        <div
            class=" border border-[#8d1942] rounded-md p-4 flex items-center justify-center flex-col gap-4 text-center">
            <div class="col-span-2  ">
                <span>Name of the Department Manager</span> <span class="font-shubuk">أسم مدير الإدارة

                </span>
            </div>
            <div class=" ">Date - <span class="font-shubuk">التاريخ</span></div>
            <input type="date" name="departmentManager[date]" class="in-input">
        </div>
    </div>
    <div class="font-semibold font-shubuk text-center text-[#8d1942] mt-4">يعود اعتماد الطلب إلى قسم الإعلام
        المختص في إدارة التسويق والإتصال</div>
    <div class="font-semibold text-center text-[#8d1942]">The application approval is up to the relevant design
        department in the Marketing and Communications Department.</div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md justify-between text-white flex items-center gap-2">
        <span>Markting & communication department approval</span>
        <span class="font-shubuk">اعتماد إدارة
            التسويق و الاتصال </span>
    </div>

    <div class="grid grid-cols-2 gap-4 mt-2">
        {{-- <div class="col-span-2">Department Manager / مدير الإدارة </div> --}}
        <div class="border border-[#8d1942] rounded-md p-4  ">
            <div class="mb-4">Signature - <span class="font-shubuk">التوقيع</span></div>
            <button type="button" class="clear-btn" data-target="signature-pad-4">Clear</button>
            <canvas id="signature-pad-4" width="400" height="150" style="border:1px solid #ccc;"></canvas>
            <input type="hidden" name="marketing[signature]" id="marketingSignature">
        </div>
        <div
            class=" border border-[#8d1942] rounded-md p-4 flex items-center justify-center flex-col gap-4 text-center">
            <div>Date - <span class="font-shubuk">التاريخ</span></div>
            <input type="date" name="marketing[date]" class="in-input">
        </div>
    </div>

    <div
        class="bg-primary mt-4 px-4 py-2 font-medium text-md rounded-md justify-between text-white flex items-center gap-2">
        <span>For design unit official use </span> <span class="font-shubuk">للاستعمال الرسمي من
            قبل وحدة
            التصميم</span>
    </div>

    {{-- <div class="grid grid-cols-1 gap-4 mt-2">
        <div class="form-group">
            <label for="requestNumber" class="flex justify-between"><span>Comments</span>
                <span class="font-shubuk">ملاحظات </span></label>
            <textarea class="in-input" cols="2" row="2" name="requestNumber" id="requestNumber">{{ $requestIdNumber }}</textarea>
        </div>
    </div> --}}

    <div class="d-flex justify-content-end mt-4">
        <!--begin::Button-->
        <a href="{{ request()->url() }}" id="kt_ecommerce_add_product_cancel" class="btn btn-light me-5">
            Cancel
        </a>
        <!--end::Button-->

        <!--begin::Button-->
        <button type="submit" id="kt_ecommerce_add_product_submit" class="btn btn-primary">
            <span class="indicator-label">
                Save Changes
            </span>
            <span class="indicator-progress">
                Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
            </span>
        </button>
        <!--end::Button-->
    </div>
</div>

@section('javaScript')
    <script>
        $(document).ready(function() {
            $(document).on("click", "a[href='.directorMessages']", function(event) {
                event.preventDefault();

                const encryptData = $(this).attr('data-director');
                // console.log(encryptData);

                const decryptData = JSON.parse(atob(encryptData));
                // console.log(decryptData);
                $("#name").html(decryptData.nameEn);
                $("#name2").html(decryptData.nameEn);
                $("#title").html(decryptData.titleEn);
                $("#desc").html(decryptData.descEn);
                $("#logo").attr('src', decryptData.logo);
                $("#logo").attr('alt', decryptData.logo);
            });

            $(document).on('change', '.subscribe', function() {
                $('.subscribe').prop('checked', false);
                $(this).prop('checked', true);
            })


            $(document).on('change', 'input[name="urgencyType"]', function() {
                let id = $(this).data('id');
                let value = $(this).val();

                if (value === 'urgent') {
                    $("#" + id).show();
                } else {
                    $("#" + id).hide();
                }
            });

        });

        const employeeCheckbox = document.getElementById('areYouEmployee');
        const managerFields = document.getElementById('manager-fields');

        employeeCheckbox.addEventListener('change', function() {
            if (this.checked) {
                managerFields.classList.remove('hidden');
            } else {
                managerFields.classList.add('hidden');
            }
        });

        // Optional: keep state after page reload (useful on validation errors)
        window.addEventListener('DOMContentLoaded', () => {
            if (employeeCheckbox.checked) {
                managerFields.classList.remove('hidden');
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const deptSig = @json($data['departmentManager']['signature'] ?? '');
            const marketingSig = @json($data['marketing']['signature'] ?? '');

            if (deptSig) {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.getElementById('signature-pad-1');
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    signaturePads['signature-pad-1'].fromDataURL(deptSig);
                };
                img.src = deptSig;
            }

            if (marketingSig) {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.getElementById('signature-pad-2');
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    signaturePads['signature-pad-2'].fromDataURL(marketingSig);
                };
                img.src = marketingSig;
            }
        });

        $(document).on('change', '.subscribe', function() {
            $('.subscribe').prop('checked', false);
            $(this).prop('checked', true);
        })

        $(document).on('change', '.mco', function() {
            $('.mco').prop('checked', false);
            $(this).prop('checked', true);
        })
        $(document).on('change', '.mcom', function() {
            $('.mcom').prop('checked', false);
            $(this).prop('checked', true);
        })


        const signaturePads = {
            'signature-pad-1': new SignaturePad(document.getElementById('signature-pad-1')),
            'signature-pad-2': new SignaturePad(document.getElementById('signature-pad-2'))
        };

        // Handle clear buttons
        document.querySelectorAll('.clear-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const target = this.getAttribute('data-target');
                signaturePads[target].clear();
            });
        });

        // On form submit, store base64 signatures in hidden inputs
        document.querySelector('form').addEventListener('submit', function(e) {
            let allValid = true;

            if (!signaturePads['signature-pad-1'].isEmpty()) {
                document.getElementById('managerSignature').value = signaturePads['signature-pad-1'].toDataURL();
            } else {
                alert("Please provide Manager's signature.");
                allValid = false;
            }

            if (!signaturePads['signature-pad-2'].isEmpty()) {
                document.getElementById('marketingSignature').value = signaturePads['signature-pad-2'].toDataURL();
            } else {
                alert("Please provide Marketing's signature.");
                allValid = false;
            }

            if (!allValid) {
                e.preventDefault(); // stop form submission if any signature is missing
            }
        });
    </script>
@endsection
