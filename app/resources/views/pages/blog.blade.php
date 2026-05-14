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
                    <h1 class="yb-section-title" @if(!$blog->image) style="margin-top:80px;" @endif>
                        {{$blog->title}}
                    </h1>
                    <div class="yb-blog-item-meta uk-margin-bottom uk-text-muted">
                        <div>
                            <span>{{$blog->created_at->format('Y-m-d')}}</span>
                        </div>

                    </div>
                    <div>
                        @php
                            // Construct full URL to this blog post for sharing purposes
                            $shareUrl    = url('v/' . $blog->id);
                            $encodedUrl  = urlencode($shareUrl);
                            $encodedTitle = urlencode($blog->title);
                            // Determine the image used for social sharing. If an image was
                            // uploaded via the control panel it will be stored on the public
                            // disk. If not, fall back to the site logo located under
                            // public/images.  This variable is only used for share links,
                            // not for rendering within the blog content itself.
                            $postImage  = $blog->image ? asset('storage/' . $blog->image) : asset('images/logo.png');
                        @endphp
                        @if($blog->image)
                            <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="yb-img-featured" />
                        @endif
                    </div>
                    <div class="uk-position-relative">
                        <div class="yb-blog-content yb-margin-bottom-2">
                            <!-- <h3 class="uk-text-bold">The Problem</h3> -->
                            {!!html_entity_decode($blog->content)!!}
                        </div>

                        {{-- Hide any file captions (e.g. image filenames) within the blog content --}}
                        <style>
                            .yb-blog-content figcaption {
                                display: none;
                            }
                        </style>
                        <div class="yb-blog-share">
                            <div class="uk-margin-bottom uk-text-muted yb-text-small">شارك</div>
                            <div>
                                <a href="https://twitter.com/share?url={{ $encodedUrl }}&amp;text={{ $encodedTitle }}" class="uk-icon-button" target="_blank" data-uk-icon="twitter" rel="noopener"></a>
                            </div>
                            <div>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" class="uk-icon-button" target="_blank" data-uk-icon="facebook" rel="noopener"></a>
                            </div>
                            <div>
                                <a href="https://pinterest.com/pin/create/button/?url={{ $encodedUrl }}&amp;media={{ urlencode($postImage) }}&amp;description={{ $encodedTitle }}" class="uk-icon-button" target="_blank" data-uk-icon="pinterest" rel="noopener"></a>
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
                    <!-- Comments section -->
                    <div class="yb-margin-bottom-2">
                        @if(session('message'))
                            <div class="uk-alert-success" uk-alert>
                                <a class="uk-alert-close" uk-close></a>
                                <p>{{ session('message') }}</p>
                            </div>
                        @endif

                        @if(isset($comments) && $comments->count())
                            <h3 class="uk-heading-line yb-section-title">
                                <span>التعليقات</span>
                            </h3>
                            <ul class="uk-comment-list">
                                @foreach($comments as $c)
                                <li>
                                    <article class="uk-comment">
                                        <header class="uk-comment-header">
                                            <div class="uk-grid-medium uk-flex-middle" uk-grid>
                                                <div class="uk-width-auto">
                                                    <!-- Placeholder avatar; optionally replace with a default avatar image -->
                                                    <img class="uk-comment-avatar uk-border-circle" src="{{ asset('images/logo.png') }}" width="60" height="60" alt="avatar">
                                                </div>
                                                <div class="uk-width-expand">
                                                    <h4 class="uk-comment-title uk-margin-remove">{{ $c->name }}</h4>
                                                    <p class="uk-comment-meta uk-margin-remove-top">{{ $c->created_at->format('Y-m-d') }}</p>
                                                </div>
                                            </div>
                                        </header>
                                        <div class="uk-comment-body">
                                            <p>{{ $c->comment }}</p>
                                        </div>
                                    </article>
                                </li>
                                @endforeach
                            </ul>
                        @endif

                        <h3 class="uk-heading-line yb-section-title">
                            <span>اترك تعليقك</span>
                        </h3>
                        <form class="uk-form-stacked" action="{{ route('comment.store', $blog->id) }}" method="POST">
                            @csrf
                            <div class="uk-margin">
                                <label for="i_comment" class="uk-form-label">التعليق*</label>
                                <textarea id="i_comment" name="comment" class="uk-textarea uk-border-rounded" rows="5"
                                    placeholder="اكتب تعليقك هنا" required></textarea>
                            </div>
                            <div data-uk-grid class="uk-child-width-1-2 uk-grid-small">
                                <div>
                                    <div class="uk-margin">
                                        <label for="i_name" class="uk-form-label">الاسم*</label>
                                        <input class="uk-input uk-border-rounded" id="i_name" name="name" type="text"
                                            placeholder="مثال: محمد" required />
                                    </div>
                                </div>
                            </div>
                            <div>
                                <button type="submit" class="uk-button uk-button-large uk-button-primary yb-btn">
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
                                    @php
                                        $hasImage = (bool) $blog->image;
                                    @endphp
                                    <div class="yb-blog-item uk-background-cover"
                                        data-src="{{ $hasImage ? asset('storage/'.$blog->image) : asset('images/logo.png') }}"
                                        data-uk-img
                                        style="{{ $hasImage ? '' : 'background-color:#fff;' }}">
                                        {{-- Only overlay real images to avoid obscuring text on white backgrounds --}}
                                        @if($hasImage)
                                            <div class="uk-overlay uk-position-cover"></div>
                                        @endif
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