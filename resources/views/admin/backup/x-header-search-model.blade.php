{{--@if (!empty(ACTION_LIST))--}}
{{--    <ul class="navbar-nav align-items-center d-none d-lg-block">--}}
{{--        <li class="nav-item">--}}
{{--            <div class="search-box" data-list='{"valueNames":["title"]}'>--}}
{{--                <form class="position-relative" data-bs-toggle="search" data-bs-display="static">--}}
{{--                    <input class="form-control search-input fuzzy-search" type="search" placeholder="Search..." aria-label="Search">--}}
{{--                    <span class="fas fa-search search-box-icon"></span>--}}
{{--                </form>--}}

{{--                <div class="btn-close-falcon-container position-absolute end-0 top-50 translate-middle shadow-none" data-bs-dismiss="search">--}}
{{--                    <div class="btn-close-falcon" aria-label="Close"></div>--}}
{{--                </div>--}}

{{--                <div class="dropdown-menu border font-base start-0 mt-2 py-0 overflow-hidden w-100">--}}
{{--                    <div class="scrollbar list py-3" style="max-height: 24rem;">--}}
{{--                        @foreach (ACTION_LIST as $g => $group)--}}
{{--                            @if(!empty($group['title']))--}}
{{--                                <!-- separator title -->--}}
{{--                                <hr class="bg-200 dark__bg-900">--}}
{{--                                <h6 class="dropdown-header fw-medium text-uppercase px-card fs--2 pt-0 pb-2">{{$group['title']}}</h6>--}}
{{--                                <!-- separator title end -->--}}
{{--                            @endif--}}

{{--                            @if(!empty($group['collapsed']))--}}
{{--                                @foreach ($group['collapsed'] as $c => $collapsed)--}}
{{--                                    <!-- item o-->--}}
{{--                                    <a class="dropdown-item px-card py-2" href="{{!empty($collapsed['routeName']) ? route($collapsed['routeName']) : ''}}">--}}
{{--                                        <div class="d-flex align-items-center">--}}
{{--                                            @if(!empty($collapsed['icon']))--}}
{{--                                                <div class="me-2">--}}
{{--                                                    <i class="{{$collapsed['icon']}}"></i>--}}
{{--                                                </div>--}}
{{--                                            @endif--}}
{{--                                            <div class="flex-1">--}}
{{--                                                <h6 class="mb-0 title">--}}
{{--                                                    {{$collapsed['label']}}--}}
{{--                                                </h6>--}}
{{--                                                @if(!empty($collapsed['item']))--}}
{{--                                                    @foreach ($collapsed['item'] as $i => $item)--}}
{{--                                                    <p class="ms-3 fs--2 mb-0 d-flex fw-semi-bold" href="{{route($item['routeName'])}}">{{$item['label']}}</p>--}}
{{--                                                    @endforeach--}}
{{--                                                @endif--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </a>--}}
{{--                                    <!-- item end -->--}}
{{--                                @endforeach--}}
{{--                            @endif--}}
{{--                        @endforeach--}}
{{--                    </div>--}}
{{--                    <div class="text-center mt-n3">--}}
{{--                        <p class="fallback fw-bold fs-1 d-none">No Result Found.</p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </li>--}}
{{--    </ul>--}}
{{--@endif--}}
