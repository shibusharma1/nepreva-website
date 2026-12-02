<?php

namespace App\Http\Controllers\FrontendControllers;

use App\Mail\ContactMail;
use App\Models\Inquiry\CareerModel;
use App\Models\Inquiry\ContactModel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\AdminAppointmentMail;
use App\Models\Banners\BannerModel;
// use App\Models\MultipleBanners\MultipleBannerModel;
use App\Models\Posts\PostModel;
use App\Models\Posts\AssociatedPostModel;
use App\Models\Posts\PostCategoryModel;
// use App\Models\Posts\PostImageModel;
use App\Models\Posts\PostDocModel;
use App\Models\Settings\SettingModel;
use App\Models\Galleries\ImageGalleryModel;
use App\Models\Galleries\ImageGalleryCategoryModel;
use App\Models\Galleries\VideoGalleryModel;
use Mail;
use App\Mail\SendMail;
// use App\Mail\SendMailContact;
// use App\Mail\SendResume;
use App\Mail\CareerApply;
use App\Mail\CareerMail;
use App\Mail\PatientAppointmentMail;
use App\Models\Galleries\VideoGalleryCategoryModel;
use App\Models\Inquiry\AppointmentModel;
use App\Models\NewsLetters\NewsletterSubscriber;
use App\Models\Posts\PostTypeModel;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Str;
use App\Models\Inquiry\DeliveryTeamRequest;
use App\Mail\DeliveryTeamRequestConfirmationMail;
use App\Mail\AdminDeliveryTeamRequestMail;
use Illuminate\Validation\ValidationException;

class FrontpageController extends Controller
{
  public function index()
  {
    $banner = BannerModel::first();
    $posts = PostModel::where('post_type', 1)->where('post_parent', 0)->with('associatePosts')->orderBy('post_order', 'asc')->paginate(10);
    $services = PostModel::where(['post_type' => '2', 'post_parent' => '0', 'status' => 1])->orderBy('post_order', 'asc')->get();
    $whynepal = PostModel::where(['id' => '225', 'post_type' => '3', 'post_parent' => '0', 'status' => 1])->orderBy('post_order', 'asc')->first();
    $professionalfoundation = PostModel::where(['id' => '224', 'post_type' => '3', 'post_parent' => '0', 'status' => 1])->orderBy('post_order', 'asc')->first();
    $insights = PostModel::where('post_type', 4)->whereNot('post_parent', 0)->with('associatePosts')->inRandomOrder()->limit(3)->get();
    $trustandsecurity = PostModel::where(['id' => '227', 'post_type' => '3', 'post_parent' => '0', 'status' => 1])->with('associatePosts')->orderBy('post_order', 'asc')->first();
    $technologyAndAi  = PostModel::where(['id' => '228', 'post_type' => '3', 'post_parent' => '0', 'status' => 1])->with('associatePosts')->orderBy('post_order', 'asc')->first();
    $faqTitle = PostModel::where(['post_type' => '3', 'id' => '235', 'status' => 1])->first();
    $faqIds = PostModel::where(['post_type' => '3', 'post_parent' => '235', 'status' => 1])->orderBy('post_order', 'asc')->pluck('id');
    $faqs = AssociatedPostModel::whereIn('post_id', $faqIds)->inRandomOrder()->limit(7)->get();

    // DELIVERY MODELS
    $engagementModels = $posts[5]->children->sortBy('post_order')->map(function ($item) {
      preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $item->post_content ?? '', $matches);

      return [
        'n' => $item->post_title,
        'b' => $item->post_excerpt,
        'f' => array_map(
          fn($value) => trim(strip_tags($value)),
          $matches[1] ?? []
        ),
      ];
    })->values();

    // QUALITY CHAIN
    $iconDefaults = ['Brief'    => 'i-doc', 'Prepare'  => 'i-pen', 'Review'   => 'i-eye', 'Sign-off' => 'i-usercheck', 'Deliver'  => 'i-send',];

    $deliveryModels = PostModel::where('post_parent', 265)->where('status', 1)->orderBy('post_order', 'asc')->get()
      ->map(function ($item) use ($iconDefaults) {
        preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $item->post_content ?? '', $matches);
        return [
          'n' => $item->post_title,
          'i' => $item->icon ?: ($iconDefaults[$item->post_title] ?? 'i-doc'),
          't' => $item->sub_title,
          'p' => $item->post_excerpt,
          'c' => array_map(
            fn($value) => trim(strip_tags($value)),
            $matches[1] ?? []
          ),
        ];
      })
      ->values();

    // TECHNOLOGY AND AI LEDGER
    $ledgerColumns = [];
    if ($technologyAndAi && !empty($technologyAndAi->post_content)) {
      $dom = new \DOMDocument();
      libxml_use_internal_errors(true);
      $dom->loadHTML(
        '<?xml encoding="UTF-8">' . $technologyAndAi->post_content,
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
      );
      libxml_clear_errors();
      $tables = $dom->getElementsByTagName('table');
      if ($tables->length > 0) {
        $rows = $tables->item(0)->getElementsByTagName('tr');
        foreach ($rows as $index => $row) {
          $cells = $row->getElementsByTagName('td');
          foreach ($cells as $columnIndex => $cell) {
            if (!isset($ledgerColumns[$columnIndex])) {
              $ledgerColumns[$columnIndex] = [
                'title' => '',
                'subtitle' => '',
                'items' => [],
              ];
            }
            if ($index === 0) {
              $heading = $cell->getElementsByTagName('h3')->item(0);
              $subtitle = $cell->getElementsByTagName('p')->item(0);
              $ledgerColumns[$columnIndex]['title'] =
                $heading ? trim($heading->textContent) : '';
              $ledgerColumns[$columnIndex]['subtitle'] =
                $subtitle ? trim($subtitle->textContent) : '';
            } else {
              $value = trim($cell->textContent);
              if ($value !== '') {
                $ledgerColumns[$columnIndex]['items'][] = $value;
              }
            }
          }
        }
      }
    }
    $ledgerColumns = array_values($ledgerColumns);
    return view('themes.default.frontpage', compact( 'banner', 'posts', 'services', 'whynepal', 'trustandsecurity', 'professionalfoundation', 'insights', 'faqTitle', 'faqs', 'technologyAndAi', 'engagementModels', 'deliveryModels', 'ledgerColumns' ));
    // return view('themes.default.frontpage', compact('banner', 'posts', 'services', 'whynepal', 'trustandsecurity', 'professionalfoundation', 'insights', 'faqTitle', 'faqs', 'technologyAndAi', 'engagementModels', 'deliveryModels', 'ledgerColumns'));
  }

  public function posttype($uri)
  {
    
    if (!check_posttype_uri($uri)) {
      abort(404);
    }
    $setting = SettingModel::where('id', 1)->first();
    $data = PostTypeModel::where('uri', $uri)->first();
    $tmpl['template'] = 'page';
    if ($tmpl['template']) {
      $data['template'] = $data['template'];
    }
    if ($data) {
      $posts = PostModel::where('post_type', $data->id)->with('associatePosts')->orderBy('post_order', 'asc')->paginate(10);
    }
    $documents = PostDocModel::where('post_id', $data['id'])->orderBy('ordering', 'desc')->get();
    $career = PostModel::where('post_type', 10)->where('id', 153)->with('associatePosts')->orderBy('post_order', 'asc')->paginate(6);
    $services = PostModel::where('post_type', $data->id)->where('id', '!=', $data['id'])->where('post_parent', 0)->orderBy('id', 'asc')->get();
    // dd($services->skip(2));
    // dd($posts[0]->associatePosts);
    return view('themes.default.' . $data['template'] . '', compact('data', 'documents', 'posts', 'setting', 'career', 'services'));
  }

   public function pagedetail($parent, $uri)
  {
// dd([$uri]);
    if (!check_uri($uri)) {
      abort(404);
    }
    $data = PostModel::where('uri', $uri)->orWhere('page_key', $uri)->first();
    $tmpl['template'] = 'single';
    if ($tmpl['template']) {
      $data['template'] = $data['template'];
    }

    if ($data->id) {
      $data->visiter = $data->visiter + 1;
      $data->save();
    }

    $pos_type = PostTypeModel::where('id', $data->post_type)->first();
    $documents = PostDocModel::where('post_id', $data['id'])->orderBy('ordering', 'desc')->get();
    if ($data && $data->post_parent == '0') {
      $data_child = PostModel::where('post_parent', $data['id'])->with(['associatePosts', 'children'])->orderBy('post_order', 'asc')->get();
      $associated_posts = AssociatedPostModel::whereIn('post_id', $data_child->pluck('id'))->paginate(8);
    } else {
      $data_child = PostModel::where('post_type', $data->post_type)->where('post_parent', $data['post_parent'])->with(['associatePosts', 'children'])->orderBy('id', 'asc')->get();
      $associated_posts = AssociatedPostModel::where('post_id', $data['id'])->paginate(8);
    }
    $related_posts = PostModel::where('post_type', $data->post_type)->where('id', '!=', $data['id'])->where('post_parent', 0)->inRandomOrder()->limit(6)->get();
    $multiphotos = $data->images()->orderBy('created_at', 'desc')->paginate(6);
    $insightIds = PostModel::where(['post_type' => '4', 'post_parent' => '0', 'status' => 1])->orderBy('post_order', 'asc')->pluck('id');
    $insights = PostModel::whereIn('post_parent', $insightIds)->inRandomOrder()->limit(2)->get();
    return view('themes.default.' . $data['template'] . '', compact('data', 'data_child', 'associated_posts', 'documents', 'pos_type', 'related_posts', 'multiphotos', 'insights'));
  }

  // public function product_detail($uri)
  // {
  //   $data = AssociatedPostModel::where('uri', $uri)->first();
  //   $post = PostModel::where('id', $data->post_id)->with('associatePosts')->first();
  //   $related = AssociatedPostModel::where('post_id', $post->id)->where('id', '!=', $data->id)->get();
  //   // dd('test',$data,$post);
  //   return view('themes.default.productdetail', compact('data', 'post', 'related'));
  // }

  public function pagedetail_child($parenturi, $uri)
  {
    $data = PostModel::where('uri', $uri)->orWhere('page_key', $uri)->first();

    $tmpl['template'] = 'single';
    if ($tmpl['template']) {
      $data['template'] = $data['template'];
    }

    if ($data->id) {
      $data->visiter = $data->visiter + 1;
      $data->save();
    }

    $data_child = PostModel::where('id', $data['post_parent'])->first();
    if ($data_child) {
      $data['template'] = $data_child['template_child'];
    }
    $associated_posts = array();
    if ($data) {
      $associated_posts = AssociatedPostModel::where('post_id', $data['id'])->get();
    }
    $post_id = $data->id;
    $documents = PostDocModel::where('post_id', $data['id'])->orderBy('ordering', 'desc')->get();
    $pos_type = PostTypeModel::where('id', $data->post_type)->first();

    // dd($data['template']);
    return view('themes.default.' . $data['template'] . '', compact('data', 'data_child', 'associated_posts', 'documents', 'pos_type'));
  }

  // public function servicetype($category_uri)
  // {
  //   $category = PostCategoryModel::where('uri', $category_uri)->first();
  //   if ($category) {
  //     $data = PostModel::where('post_category', $category->id)->orderBy('post_order', 'desc')->get();
  //     return view('themes.default.service-list', compact('data', 'category'));
  //   }
  //   return false;
  // }

  public function apply($parenturi, $uri)
  {
    $data = PostModel::where('uri', $uri)->orWhere('page_key', $uri)->first();
    if ($data) {
      return view('themes.default.apply', compact('data'));
    }
  }

  public function navigation($uri)
  {
    $getId = PostModel::where(['uri' => $uri])->first();
    $childCount = PostModel::where(['post_parent' => $getId->id])->count();
    if ($childCount > 0) {
      $parent_post = PostModel::where('uri', $uri)->first();
      $post = PostModel::where(['post_parent' => intval($getId->id)])->orderBy('post_order', 'asc')->paginate(15);
      $template = $parent_post->template;
    } else {
      $parent_post = PostModel::where('uri', $uri)->first();
      $post = PostModel::where('uri', $uri)->first();
      $template = $post->template;
      $news_updates = PostModel::where(['post_type' => 9])->orderBy('post_order', 'asc')->paginate(15);
    }
    $bod = PostModel::where(['post_type' => 12])->get();
    return view('themes.default.' . $template . '', compact('post', 'bod', 'parent_post', 'news_updates'));
  }

  // public function category_navigation($uri)
  // {
  //   $post_category = PostCategoryModel::where('uri', trim($uri))->first();
  //   if ($post_category->id == 2) {
  //     $data =  PostModel::where(['post_category' => $post_category->id])->orderBy('post_order', 'asc')->paginate(15);
  //     return view('themes.default.completed', compact('data', 'post_category'));
  //   } else {
  //     $data =  PostModel::where(['post_category' => $post_category->id])->orderBy('post_order', 'asc')->paginate(15);
  //     return view('themes.default.ongoing', compact('data', 'post_category'));
  //   }
  // }

  /***********************************
   ******** Root Navigation ***********
   ************************************/

  // public function photo_gallery($cat_id)
  // {
  //   $data = ImageGalleryModel::where(['category_id' => $cat_id])->get();
  //   $cat = ImageGalleryCategoryModel::where(['id' => $cat_id])->first();
  //   return view('themes.default.photo_gallery_thumbnail', compact('data', 'cat'));
  // }

  public function sendmail()
  {
    $data = SettingModel::where('id', 1)->first();
    Mail::to($data->email_primary)->send(new SendMail());
    return redirect()->back()->with('message', 'Contact message successfully sent.');
  }

  public function build_your_delivery_team(Request $request)
  {
    // dd($request->all());
    // $g_recaptcha_response = $request->input('g_recaptcha_response');
    // $result = $this->getCaptcha($g_recaptcha_response);
    // if ($result->success == true && $result->score > 0.5) {
    try {
      $request->validate([
        'name'      => 'required|string|max:255',
        'email'     => 'required|email:rfc,dns|max:255',
        'company'   => 'nullable|string|max:255',
        'country'   => 'nullable|string|max:100',
        'role'      => 'nullable|string|max:150',

        'svc'       => 'nullable|string',
        'volume'    => 'nullable|string|max:100',
        'cur'       => 'nullable|string|max:100',
        'des'       => 'nullable|string|max:100',
        'systems'   => 'nullable|string|max:100',

        'timeline'  => 'nullable|string|max:100',
        'model'     => 'nullable|string',

        'msg'       => 'nullable|string|max:5000',
      ]);

      if ($request->isMethod('post')) {
        $deliveryRequest = DeliveryTeamRequest::create([
          'name'             => $request->name,
          'email'            => $request->email,
          'company'          => $request->company,
          'country'          => $request->country,
          'role'             => $request->role,
          'service'          => $request->svc,
          'volume'           => $request->volume,
          'currency'         => $request->cur,
          'destination'      => $request->des,
          'systems'           => $request->systems,
          'timeline'         => $request->timeline,
          'engagement_model' => $request->model,
          'message'          => $request->msg,
          'status'           => 'Pending',
        ]);
        // Customer confirmation email
        Mail::to($deliveryRequest->email)
          ->queue(new DeliveryTeamRequestConfirmationMail($deliveryRequest));
        // Admin notification email
        $setting = SettingModel::where('id', 1)->first();
        $adminEmail = $setting->email_primary ?? null;
        if ($adminEmail) {
          Mail::to($adminEmail)
            ->queue(new AdminDeliveryTeamRequestMail($deliveryRequest));
        }
        // Additional admin email
        $adminEmail = "ss02001135@gmail.com";
        Mail::to($adminEmail)->queue(new AdminDeliveryTeamRequestMail($deliveryRequest));
        $message = "Thank you for your delivery team request. Our team will review your requirements and contact you shortly.";
        return view(
          'themes.default.inquiry-success',
          [
            'message' => $message,
            'name' => $deliveryRequest->name,
          ]
        );
      }
    } catch (ValidationException $e) {
       return redirect()->back()
        ->withInput()
        ->withErrors($e->validator);
    } catch (\Exception $e) {
      \Log::error('Delivery Team Request Error: ' . $e->getMessage());
      return redirect()->back()->withInput()->with([
        'error' => true,
        'message' => app()->isLocal()
          ? $e->getMessage()
          : 'Something went wrong. Please try again.'
      ]);
    }
    // } else {
    //   return redirect()->back()->with([
    //     'error' => true,
    //     'message' => 'You are Robot.'
    //   ]);
    // }
  }

  public function sendmail_contact(Request $request)
  {
    // dd($request->all());
    // $g_recaptcha_response = $request->input('g_recaptcha_response');
    // $result = $this->getCaptcha($g_recaptcha_response);
    // if ($result->success == true) {
    try {
      $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email',
        // 'number' => 'nullable|string|max:255',
        'model' => 'nullable|string',
        'message' => 'nullable|string',
        'country' => 'nullable|string|max:255',
        'company' => 'nullable|string',
        'svc' => 'nullable|string',
      ]);

      if ($request->isMethod('post')) {
        $contact = ContactModel::create([
          'full_name' => $request->full_name,
          'email' => $request->email,
          // 'number' => $request->phone,
          'model' => $request->model,
          'message' => $request->message,
          'country' => $request->country,
          'company' => $request->company,
          'svc' => $request->svc,
          // 'country' => $request->lname,
        ]);
        // return new ContactMail();
        // Mail::to($request->email)->send(new ContactMail());
        $setting = SettingModel::where('id', 1)->first();
        $adminEmail = $setting->email_primary;

        Mail::to($adminEmail)
          ->queue(new ContactMail($contact));

        $name = $request->full_name;
        $message = "<p>Thank you for contacting us. One of our team will be in touch with you soon.</p>";
        return view('themes.default.inquiry-success', compact('message', 'name'));
      }
    } catch (ValidationException $e) {
      return redirect()->back()->with([
        'error' => true,
        'message' => $e->validator->errors()->all()
      ]);
    } catch (Exception $e) {
      return redirect()->back()->with([
        'error' => true,
        'message' => app()->isLocal() ? $e->getMessage() : 'Something went wrong. Please try again.'
      ]);
    }
    // } else {
    //   return redirect()->back()->with([
    //     'error' => true,
    //     'message' => 'You are Robot.'
    //   ]);
    // }
  }

  public function sendmail_resume(Request $request)
  {
    // dd('test',$request->all());
    $g_recaptcha_response = $request->input('g_recaptcha_response');
    $result = $this->getCaptcha($g_recaptcha_response);
    if ($result->success == true) {
      try {
        $request->validate([
          'position' => 'required|exists:cl_posts,id',
          'name' => 'required|string|max:255',
          'phone' => 'required|string|max:20',
          'email' => 'required|email|max:255',
          'experience' => 'required|numeric|min:0',
          'ctc' => 'required|string',
          'organization' => 'required|string|max:255',
          'cv' => 'required|mimes:doc,docx,pdf|max:2048',
          'cover' => 'required|mimes:doc,docx,pdf|max:2048'
        ]);

        $position = PostModel::where('id', $request->position)->first();
        $cvFile = $request->file('cv');
        $cvName = time() . '-' . $cvFile->getClientOriginalName();
        $cvFile->move(public_path('uploads/cv'), $cvName);

        $coverFile = $request->file('cover');
        $coverName = time() . '-' . $coverFile->getClientOriginalName();
        $coverFile->move(public_path('uploads/coverletter'), $coverName);
        $create = CareerModel::create([
          'fname'    => $request->name,
          'lname'    => $request->last_name,
          'email'    => $request->email,
          'number'   => $request->phone,
          'message'  => $request->experience,
          'cv'       => $cvName,
          'cover'    => $coverName,
          'subject'  => $request->ctc,
          'country'  => $request->organization,
          'position' => $position->post_title,
        ]);
        return new CareerMail();
        // Mail::to($request->email)->send(new CareerMail());
        $name = $request->name;
        $message = "<p>Thank you for applying. One of our team will be in touch with you soon.</p>";

        return view('themes.default.inquiry-success', compact('message', 'name'));

        // return redirect('/')->with([
        //     'success' => true,
        //     'message' => 'Quotation Sent Successfully. One of our member will contact you soon.'
        // ]);
      } catch (ValidationException $e) {
        return redirect()->back()->with([
          'error' => true,
          'message' => $e->validator->errors()->all()
        ]);
      } catch (Exception $e) {
        return redirect()->back()->with([
          'error' => true,
          'message' => app()->isLocal() ? $e->getMessage() : 'Something went wrong. Please try again.'
        ]);
      }
    } else {
      return redirect()->back()->with([
        'error' => true,
        'message' => 'You are Robot.'
      ]);
    }
  }

  // public function sendmail_resume(Request $request)
  // {
  //   try{
  //     $g_recaptcha_response = $request->input('g_recaptcha_response2');
  //     $result = $this->getCaptcha($g_recaptcha_response);

  //     if ($result->success == true) {
  //       // dd($request->all());
  //         $validated = $request->validate([
  //           'position' => 'required|exists:posts,id',
  //           'name' => 'required|string|max:255',
  //           'phone' => 'required|string|max:20',
  //           'email' => 'required|email|max:255',
  //           'experience' => 'required|numeric|min:0',
  //           'ctc' => 'required|string',
  //           'organization' => 'required|string|max:255',
  //           'cv' => 'required|mimes:doc,docx,pdf|max:2048',
  //           'cover' => 'required|mimes:doc,docx,pdf|max:2048'
  //         ]);

  //         $cvFile = $request->file('cv');
  //         $cvName = time() . '-' . $cvFile->getClientOriginalName();
  //         $cvFile->move(public_path('uploads/cv'), $cvName);

  //         $coverFile = $request->file('cover');
  //         $coverName = time() . '-' . $coverFile->getClientOriginalName();
  //         $coverFile->move(public_path('uploads/coverletter'), $coverName);
  //         $create = CareerModel::create([
  //             'fname'    => $request->name,
  //             'lname'    => $request->last_name,
  //             'email'    => $request->email,
  //             'number'   => $request->phone,
  //             'message'  => $request->experience,
  //             'cv'       => $cvName,
  //             'cover'    => $coverName,
  //             'subject'  => $request->ctc,
  //             'country'  => $request->organization,
  //             'position' => $request->position,
  //         ]);
  //         // return new CareerMail();
  //         $name = $request->name;
  //         $message = "<p>Thanks for applying. One of our team will be in touch with you soon.</p>";

  //         return view('themes.default.inquiry-success', compact('message', 'name'));
  //     } else {
  //         return back()->with(['error'=> true,
  //         'message'=>'Please try again']);
  //     }
  //   }catch(Exception $e){
  //     return back()->with(['error'=> true,
  //         'message'=> $e->getMessage() ]);
  //   }
  // }


  private function getCaptcha($Secretkey)
  {
    $secret = env('SECRET_KEY');
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$Secretkey}");
    $return = json_decode($response);
    return $return;
  }

  public function career_navigation(Request $request)
  {
    $data['career_title'] = $request->input('post_title');
    return view('themes.default.apply', $data);
  }

  public function career_apply()
  {
    $data['career_title'] = request()->segment(3);
    return view('themes.default.apply', $data);
  }

  public function career_apply_action()
  {
    $data = SettingModel::where('id', 1)->first();
    Mail::to($data->email_primary)->send(new CareerApply());
    return redirect()->back()->with('message', 'Successfully Applied.');
  }

  public function postby_category($id)
  {
    $post_category = PostCategoryModel::where(['id' => $id])->first();
    $data = PostModel::where(['post_category' => $id])->paginate(20);
    if ($data) {
      return view('themes.default.postbycategory', compact('data', 'post_category'));
    }
    return false;
  }

  public function postby_parent($id)
  {
    $childCount = PostModel::where(['post_parent' => $id])->count();
    if ($childCount > 0) {
      $parent_post = PostModel::where('post_parent', $id)->first();
      $post = PostModel::where(['post_parent' => intval($id)])->orderBy('post_order', 'asc')->paginate(15);
      return view('themes.default.template-project-list', compact('post', 'parent_post'));
    }
    return false;
  }

  //News letter subscriber
  public function newsletter(Request $request)
  {
    $g_recaptcha_response = $request->input('g_recaptcha_response');
    $result = $this->getCaptcha($g_recaptcha_response);
    if ($result->success == true && $result->score > 0.5) {
      try {
        $validator = Validator::make($request->all(), [
          // 'name' => 'required|string|max:255',
          'email' => 'required|email|max:255',
        ]);
        if ($validator->fails()) {

          return back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', 'Please check the form fields.');
        }
        $existingSubscriber = NewsletterSubscriber::where('email', $request->email)
          ->first();
        Log::info($existingSubscriber);
        if ($existingSubscriber) {
          return back()
            ->withInput()
            ->with('message', 'You are already subscribed.');
        }
        $newslettersubscriber = new NewsletterSubscriber();
        // $newslettersubscriber->name = $request->name;
        $newslettersubscriber->email = $request->email;
        $newslettersubscriber->subscribed_at = now();
        $newslettersubscriber->save();
        return back()->with('success', 'Successfully subscribed to our newsletter.');
      } catch (\Exception $e) {
        Log::info($e);
        return back()
          ->withInput()
          ->with('error', 'Unable to process your request right now.');
      }
    } else {
      return back()->with('error', 'You are Robot.');
    }
  }
}
