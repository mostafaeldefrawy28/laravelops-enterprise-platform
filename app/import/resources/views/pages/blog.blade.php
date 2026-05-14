@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section>
        <div class="yb-section-point-wrapper">
            <div class="uk-container">
                <div class="yb-section-point">
                    <span>المدونة</span>
                </div>
            </div>
        </div>
        <div class="uk-container">
            <div data-uk-grid class="uk-grid-divider">
                <div class="uk-width-3-4@m yb-section-padding">
                    <h1 class="yb-section-title">
                        {{$blog->title}}
                    </h1>
                    <div class="yb-blog-item-meta uk-margin-bottom uk-text-muted">
                        <div>
                            <span>{{$blog->created_at->format('Y-m-d')}}</span>
                        </div>

                    </div>
                    <div>
                        <img src="src/img/blog/01.jpg" alt="" class="yb-img-featured " />
                    </div>
                    <div class="uk-position-relative">
                        <div class="yb-blog-content yb-margin-bottom-2">
                            <!-- <h3 class="uk-text-bold">The Problem</h3> -->
                            {!!html_entity_decode($blog->content)!!}
                        </div>
                        <div class="yb-blog-share">
                            <div class="uk-margin-bottom uk-text-muted yb-text-small">Share</div>
                            <div>
                                <a href="#" class="uk-icon-button" data-uk-icon="twitter"></a>
                            </div>
                            <div>
                                <a href="#" class="uk-icon-button" data-uk-icon="facebook"></a>
                            </div>
                            <div>
                                <a href="#" class="uk-icon-button" data-uk-icon="pinterest"></a>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="yb-margin-bottom-2">
              <h3 class="uk-heading-line yb-section-title">
                <span>3 Comments</span>
              </h3>
              <ul class="uk-comment-list ">
                <li>
                  <article class="uk-comment uk-visible-toggle" tabindex="-1">
                    <header class="uk-comment-header uk-position-relative">
                      <div class="uk-grid-medium uk-flex-middle uk-grid" data-uk-grid="">
                        <div class="uk-width-auto uk-first-column">
                          <img class="uk-comment-avatar uk-border-circle" src="src/img/people/01.jpg" width="80" height="80" alt="" />
                        </div>
                        <div class="uk-width-expand">
                          <h4 class="uk-comment-title uk-margin-remove">
                            <a class="uk-link-reset" href="#">Mujtaba Nazki</a>
                          </h4>
                          <p class="uk-comment-meta uk-margin-remove-top">
                            <a class="uk-link-reset" href="#">12 days ago</a>
                          </p>
                        </div>
                      </div>
                      <div class="uk-position-top-right uk-position-small uk-hidden-hover">
                        <a class="uk-link-muted" href="#">Reply</a>
                      </div>
                    </header>
                    <div class="uk-comment-body">
                      <p>
                        Aliquip veniam delectus, Marfa eiusmod Pinterest in do umami
                        readymade swag. Selfies iPhone Kickstarter, drinking vinegar
                        jean.
                      </p>
                    </div>
                  </article>
                  <ul>
                    <li>
                      <article class="uk-comment uk-visible-toggle" tabindex="-1">
                        <header class="uk-comment-header uk-position-relative">
                          <div class="uk-grid-medium uk-flex-middle uk-grid" data-uk-grid="">
                            <div class="uk-width-auto uk-first-column">
                              <img class="uk-comment-avatar uk-border-circle" src="src/img/people/02.jpg" width="80" height="80" alt="" />
                            </div>
                            <div class="uk-width-expand">
                              <h4 class="uk-comment-title uk-margin-remove">
                                <a class="uk-link-reset" href="#">Karsh Soni</a>
                              </h4>
                              <p class="uk-comment-meta uk-margin-remove-top">
                                <a class="uk-link-reset" href="#">12 days ago</a>
                              </p>
                            </div>
                          </div>
                          <div class="uk-position-top-right uk-position-small uk-hidden-hover">
                            <a class="uk-link-muted" href="#">Reply</a>
                          </div>
                        </header>
                        <div class="uk-comment-body">
                          <p>
                            Lorem ipsum dolor sit amet, consetetur sadipscing elitr,
                            sed diam nonumy eirmod tempor invidunt ut labore et dolore
                            magna aliquyam erat, sed diam voluptua. At vero eos et
                            accusam
                          </p>
                        </div>
                      </article>
                    </li>
                  </ul>
                </li>
                <li>
                  <article class="uk-comment uk-visible-toggle" tabindex="-1">
                    <header class="uk-comment-header uk-position-relative">
                      <div class="uk-grid-medium uk-flex-middle uk-grid" data-uk-grid="">
                        <div class="uk-width-auto uk-first-column">
                          <img class="uk-comment-avatar uk-border-circle" src="src/img/people/03.jpg" width="80" height="80" alt="" />
                        </div>
                        <div class="uk-width-expand">
                          <h4 class="uk-comment-title uk-margin-remove">
                            <a class="uk-link-reset" href="#">karimovitche</a>
                          </h4>
                          <p class="uk-comment-meta uk-margin-remove-top">
                            <a class="uk-link-reset" href="#">12 days ago</a>
                          </p>
                        </div>
                      </div>
                      <div class="uk-position-top-right uk-position-small uk-hidden-hover">
                        <a class="uk-link-muted" href="#">Reply</a>
                      </div>
                    </header>
                    <div class="uk-comment-body">
                      <p>
                        Aliquip veniam delectus, Marfa eiusmod Pinterest in do umami
                        readymade swag. Selfies iPhone Kickstarter, drinking vinegar
                        jean shorts fixie consequat flexitarian four loko.
                      </p>
                    </div>
                  </article>
                </li>
              </ul>
            </div> -->
                    <div class="yb-margin-bottom-2">
                        <h3 class="uk-heading-line yb-section-title">
                            <span>اترك تعليقك</span>
                        </h3>
                        <form class="uk-form-stacked">
                            <div class="uk-margin">
                                <label for="i_comment" class="uk-form-label">التعليق*</label>
                                <textarea id="i_comment" class="uk-textarea uk-border-rounded" rows="5"
                                    placeholder="اكتب تعليقك هنا"></textarea>
                            </div>
                            <div data-uk-grid="" class="uk-child-width-1-2 uk-grid-small uk-grid">
                                <div class="uk-first-column">
                                    <div class="uk-margin">
                                        <label for="i_name" class="uk-form-label">الاسم</label>
                                        <input class="uk-input uk-border-rounded" id="i_name" type="text"
                                            placeholder="مثال: محمد" />
                                    </div>
                                </div>
                                <div>
                                    <div class="uk-margin">
                                        <label for="i_email" class="uk-form-label">البريد الالكتروني*</label>
                                        <input class="uk-input uk-border-rounded" id="i_email" type="text"
                                            placeholder="مثال: email@email.com" />
                                    </div>
                                </div>
                            </div>
                            <div class="uk-margin uk-grid-small uk-child-width-auto uk-grid">

                            </div>
                            <div>
                                <button class="uk-button  uk-button-large  uk-button-primary yb-btn  ">
                                    <span class="uk-margin-small-right uk-margin-small-left">اضافة التعليق</span>
                                    <span data-uk-icon="arrow-left"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="yb-margin-bottom-2">
                        <h3 class="uk-heading-line yb-section-title">
                            <span>اقرأ المزيد من المقالات</span>
                        </h3>
                        <div data-uk-grid class="uk-grid-medium uk-child-width-1-2@s ">
                            @foreach($twoBlogs as $blog)
                            <div>
                                <a href="{{url('v/' . $blog->id)}}">
                                    <div class="yb-blog-item uk-background-cover" data-src="src/img/blog/02.jpg"
                                        data-uk-img>
                                        <div class="uk-overlay uk-position-cover"> </div>
                                        <div class="uk-overlay uk-position-top">
                                        </div>
                                        <div class="uk-overlay uk-position-bottom">
                                            <h5 class="yb-blog-item-title uk-text-truncate">
                                                {{$blog->title}}
                                            </h5>
                                            <div class="yb-blog-item-meta">
                                                <div>
                                                    <span>{{$blog->created_at->format('Y-m-d')}}</span>
                                                </div>
                                            
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="uk-width-1-4@m yb-section-padding">

                </div>
            </div>
        </div>
    </section>
</main> <!-- end main section -->
@endsection
@extends('pages.layout.footer')