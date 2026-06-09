<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Models\Result;
use App;

class CertificateGeneratorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function studentCertificate($id){
		set_time_limit(300);
        $pdf = App::make('dompdf.wrapper');
        $pdf->loadHTML($this->convert_into_html($id))->setPaper('a4','landscape')->setWarnings(false);
        return $pdf->stream();
    }

    public function convert_into_html($id){
        $certifiedStudent = Result::where('unique_id',$id)->where('status','PASS')->first();
        $certificateData = Certificate::where('status','enable')->first();
        return view('generate_pdf',compact('certificateData','certifiedStudent'));
    }

    public function index(){
        $cert = Certificate::first();
        return view('backend.pages.cert.index',compact('cert'));
    }

    public function store(Request $request){
        $request->validate([
            'certification_title' => 'nullable|string',
            'certification_title_left_icon' => 'nullable|mimes:png,jpg,jpeg',
            'certification_title_right_icon' => 'nullable|mimes:png,jpg,jpeg',
            'student_name_left_icon' => 'nullable|mimes:png,jpg,jpeg',
            'student_name_right_icon' => 'nullable|mimes:png,jpg,jpeg',
            'certification_description' => 'nullable|string',
            'description_left_icon' => 'nullable|mimes:png,jpg,jpeg',
            'description_right_icon' => 'nullable|mimes:png,jpg,jpeg',
            'signature_one_img' => 'nullable|mimes:png,jpg,jpeg',
            'signature_two_img' => 'nullable|mimes:png,jpg,jpeg',
            'brand_logo_one' => 'nullable|mimes:png,jpg,jpeg',
            'brand_logo_two' => 'nullable|mimes:png,jpg,jpeg',
        ]);

        $host = $_SERVER['HTTP_HOST'];

        $cert = Certificate::find(1);
        $cert->certification_title = $request->certification_title;
        $cert->certification_description = trim($request->certification_description);

        if($request->hasFile('certification_title_left_icon')){
            $coverPath = $request->file('certification_title_left_icon')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->certification_title_left_icon = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        if($request->hasFile('certification_title_right_icon')){
            $coverPath = $request->file('certification_title_right_icon')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->certification_title_right_icon = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        if($request->hasFile('student_name_left_icon')){
            $coverPath = $request->file('student_name_left_icon')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->student_name_left_icon = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        if($request->hasFile('student_name_right_icon')){
            $coverPath = $request->file('student_name_right_icon')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->student_name_right_icon = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        if($request->hasFile('description_left_icon')){
            $coverPath = $request->file('description_left_icon')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->description_left_icon = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        if($request->hasFile('description_right_icon')){
            $coverPath = $request->file('description_right_icon')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->description_right_icon = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        if($request->hasFile('brand_logo_one')){
            $coverPath = $request->file('brand_logo_one')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->brand_logo_one = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        if($request->hasFile('brand_logo_two')){
            $coverPath = $request->file('brand_logo_two')->store('public/certificate');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $cert->brand_logo_two = "https://".$host."/storage/".$imgNameOne."/".$imgNameTwo;
        }

        $cert->save();

        $notification = array(
            'messege' => 'Certificate Template Updated',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}

