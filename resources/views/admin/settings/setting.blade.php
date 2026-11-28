@extends('admin.master')
@section('title', 'Setting')
@section('breadcrumb')
@endsection
@section('content')

    <form class="form-horizontal" role="form" action="{{ url('admin/settings', 1) }}" method="post"
        enctype="multipart/form-data">
        {{ csrf_field() }}
        <input type="hidden" name="_method" value="PUT" />
        <div class="col-md-9">
            <!-- Input Fields -->
            <div class="panel">
                <div class="panel-heading">
                    <span class="panel-title">Settings</span>
                </div>
                <div class="panel-body">

                    <div class="form-group">
                        <label for="inputStandard" class="col-lg-3 control-label">Site Name</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="" name="site_name" class="form-control" placeholder=""
                                    value="{{ $data->site_name }}" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputStandard" class="col-lg-3 control-label">Office Location</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" class="form-control" id="" name="address"
                                    value="{{ $data->address }}" />

                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputStandard" class="col-lg-3 control-label">Time Zone</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" class="form-control" id="" name="address2"
                                    value="{{ $data->address2 }}" />

                            </div>
                        </div>
                    </div>




                    <div class="form-group">
                        <label for="inputStandard" class="col-lg-3 control-label">Email Primary</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="" name="email_primary" class="form-control"
                                    placeholder="" value="{{ $data->email_primary }}" />
                            </div>
                        </div>
                    </div>

                    {{-- <div class="form-group">
            <label for="inputStandard" class="col-lg-3 control-label">Email Secondary</label>
            <div class="col-lg-8">
              <div class="bs-component">
                <input type="text" id="" name="email_secondary" class="form-control" placeholder=""
                  value="{{$data->email_secondary}}" />
              </div>
            </div>
          </div> --}}

                    {{-- <div class="form-group">
            <label for="inputStandard" class="col-lg-3 control-label">Phone Primary</label>
            <div class="col-lg-8">
              <div class="bs-component">
                <input type="text" id="" name="phone" class="form-control" placeholder="" value="{{$data->phone}}" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="inputStandard" class="col-lg-3 control-label">Phone Secondary</label>
            <div class="col-lg-8">
              <div class="bs-component">
                <input type="text" id="" name="phone2" class="form-control" placeholder="" value="{{$data->phone2}}" />
              </div>
            </div>
          </div> --}}


                    {{-- <div class="form-group">
            <label for="inputStandard" class="col-lg-3 control-label">Frontpage Youtube Video </label>
            <div class="col-lg-8">
              <div class="bs-component">
                <!-- <input type="text" id="" name="website" class="form-control" placeholder="" value="{{$data->website}}" /> -->
                <textarea class="form-control" id="contentEditor1" name="website"
                  rows="7">{{$data->website}}</textarea>
              </div>
            </div>
          </div> --}}

                    <div class="form-group">
                        <label class="col-lg-3 control-label" for="textArea2"> Response Time</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <textarea class="form-control" id="contentEditor1" name="google_map" rows="7">{{ $data->google_map }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-3 control-label" for="textArea2"> Footer Text 1</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                {{-- <input type="text" class="form-control" id="" name="welcome_title" rows="3"
                  value="{{$data->welcome_title}}" /> --}}
                                <textarea class="form-control" id="" name="welcome_title" rows="3">{{ $data->welcome_title }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-3 control-label" for="textArea2">Footer Text 2</label>
                        <div class="col-lg-9">
                            <div class="bs-component">
                                <textarea class="form-control" id="" name="welcome_text" rows="3">{{ $data->welcome_text }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputStandard" class="col-lg-3 control-label">Meta Key</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="" name="meta_key" class="form-control" placeholder=""
                                    value="{{ $data->meta_key }}" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputStandard" class="col-lg-3 control-label">Meta Description</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="" name="meta_description" class="form-control"
                                    placeholder="" value="{{ $data->meta_description }}" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-3 control-label" for="textArea2">Copyright Text</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <textarea class="form-control" id="" name="copyright_text" rows="3">{{ $data->copyright_text }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="panel-heading">
                        <span class="panel-title">Build Your Dream CTA</span>
                    </div>
                    <br>
                    <div class="form-group">
                        <label class="col-lg-3 control-label" for="cta_title">CTA Title</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <input type="text" id="" name="cta_title" class="form-control"
                                    placeholder="" value="{{ $data->cta_title }}" />
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-3 control-label" for="cta_brief">CTA Brief</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <textarea class="form-control" id="cta_brief" name="cta_brief" rows="3">{{ $data->cta_brief }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-3 control-label" for="editor2">CTA Description</label>
                        <div class="col-lg-8">
                            <div class="bs-component">
                                <textarea class="form-control my-editor" id="editor2" name="cta_contents" rows="5">{{ $data->cta_contents }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-lg-3 control-label" for=""></label>
                        <div class="col-lg-6">
                            <div class="bs-component">
                                <input type="submit" class="form-control btn btn-primary" name="submit"
                                    value="Submit" />
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-form">
                <div class="sid_ mb10">
                    <h4> Facebook Link </h4>
                    <div class="bs-component">
                        <input type="text" id="" name="facebook_link" class="form-control" placeholder=""
                            value="{{ $data->facebook_link }}" />
                    </div>
                </div>
                <div class="sid_ mb10">
                    <h4>Linkedin </h4>
                    <div class="bs-component">
                        <input type="text" id="" name="linkedin_link" class="form-control" placeholder=""
                            value="{{ $data->linkedin_link }}" />
                    </div>
                </div>
                <div class="sid_ mb10">
                    <h4> Instagram </h4>
                    <div class="bs-component">
                        <input type="text" id="" name="instagram_link" class="form-control" placeholder=""
                            value="{{ $data->instagram_link }}" />
                    </div>
                </div>
                <div class="sid_ mb10">
                    <h4> Google Plus</h4>
                    <div class="bs-component">
                        <input type="text" id="" name="google_plus" class="form-control" placeholder=""
                            value="{{ $data->google_plus }}" />
                    </div>
                </div>
                <div class="sid_ mb10">
                    <h4> Twitter Link </h4>
                    <div class="bs-component">
                        <input type="text" id="" name="twitter_link" class="form-control" placeholder=""
                            value="{{ $data->twitter_link }}" />
                    </div>
                </div>

                <div class="sid_ mb10">
                    <h4> YouTube</h4>
                    <div class="bs-component">
                        <input type="text" id="" name="youtube_link" class="form-control" placeholder=""
                            value="{{ $data->youtube_link }}" />
                    </div>
                </div>

                <div class="sid_ mb10">
                    <h4>Professional Heritage</h4>
                    <div class="bs-component">
                        <input type="text" name="professional_heritage" class="form-control"
                            placeholder="Professional Heritage" value="{{ $data->professional_heritage }}" />
                    </div>
                </div>

                <div class="sid_ mb10">
                    <h4>Group Professionals</h4>
                    <div class="bs-component">
                        <input type="text" name="group_professionals" class="form-control"
                            placeholder="Group Professionals" value="{{ $data->group_professionals }}" />
                    </div>
                </div>

                <div class="sid_ mb10">
                    <h4>Chartered Accountants</h4>
                    <div class="bs-component">
                        <input type="text" name="chartered_accountants" class="form-control"
                            placeholder="Chartered Accountants" value="{{ $data->chartered_accountants }}" />
                    </div>
                </div>

                <div class="sid_ mb10">
                    <h4>Active Markets</h4>
                    <div class="bs-component">
                        <input type="text" name="active_markets" class="form-control" placeholder="Active Markets"
                            value="{{ $data->active_markets }}" />
                    </div>
                </div>

                <div class="sid_ mb10">
                    <h4>Active Countries</h4>
                    <div class="bs-component">
                        <input type="text" name="active_countries" class="form-control"
                            placeholder="Active Countries" value="{{ $data->active_countries }}" />
                    </div>
                </div>

            </div>
        </div>
    </form>
@endsection
