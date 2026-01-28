<x-layout.verified>
    <section class="pt-5 pb-5">
        <div class="container">
            <div class="row align-items-center">
                <x-instructor.info />
            </div>

            <!-- Content -->
            <div class="row mt-0 mt-md-4">
                <!-- Side navbar -->
                <div class="col-lg-3 col-md-4 col-12">
                    @include('instructor._nav')
                </div>

                <!-- Quiz -->
                <div class="col-lg-9 col-md-8 col-12">
                    <!-- Card -->
                    <div class="card mb-4">
                        <!-- Card header -->
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-0">Quiz</h3>
                            </div>
                            <div>
                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addQuizQuestionModal">Add New Quiz</a>
                            </div>
                        </div>
                        <!-- Card body -->
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-centered text-nowrap">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- quiz img -->
                                                    <a href="#"><img src="{{ asset('assets/images/course/course-javascript.jpg') }}" alt="course" class="rounded img-4by3-lg"></a>
                                                    <!-- quiz content -->
                                                    <div class="ms-3">
                                                        <h4 class="mb-2"><a href="{{ route('instructor.quiz.show'); }}" class="text-inherit">Javascript Basic Quiz</a></h4>
                                                        <div>
                                                            <span>
                                                                <span class="me-2 align-middle"><i class="fe fe-list"></i></span>
                                                                15 Questions
                                                            </span>
                                                            <span class="ms-2">
                                                                <span class="me-2 align-middle"><i class="fe fe-clock"></i></span>
                                                                30 Minutes
                                                            </span>
                                                            <a href={{ route('instructor.quiz.show'); }}" class="ms-2 text-body">
                                                                <span class="me-2 align-middle"><i class="fe fe-file-text"></i></span>
                                                                Result
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <!-- icon -->
                                                <div>
                                                    <a href="#" class="text-inherit"><i class="fe fe-settings"></i></a>
                                                    <a href="#" class="ms-2 link-danger"><i class="fe fe-trash-2"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- quiz img -->
                                                    <a href="#"><img src="{{ asset('assets/images/course/course-react.jpg') }}" alt="course" class="rounded img-4by3-lg"></a>
                                                    <!-- quiz content -->
                                                    <div class="ms-3">
                                                        <h4 class="mb-2"><a href="{{ route('instructor.quiz.show'); }}" class="text-inherit">React Basic Quiz</a></h4>
                                                        <div>
                                                            <span>
                                                                <span class="me-2 align-middle"><i class="fe fe-list"></i></span>
                                                                20 Questions
                                                            </span>
                                                            <span class="ms-2">
                                                                <span class="me-2 align-middle"><i class="fe fe-clock"></i></span>
                                                                18 Minutes
                                                            </span>
                                                            <a href={{ route('instructor.quiz.show'); }}" class="ms-2 text-body">
                                                                <span class="me-2 align-middle"><i class="fe fe-file-text"></i></span>
                                                                Result
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <!-- icon -->
                                                <div>
                                                    <a href="#" class="text-inherit"><i class="fe fe-settings"></i></a>
                                                    <a href="#" class="ms-2 link-danger"><i class="fe fe-trash-2"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- quiz img -->
                                                    <a href="#"><img src="{{ asset('assets/images/course/course-css.jpg') }}" alt="course" class="rounded img-4by3-lg"></a>
                                                    <!-- quiz content -->
                                                    <div class="ms-3">
                                                        <h4 class="mb-2"><a href="{{ route('instructor.quiz.show'); }}" class="text-inherit">CSS Beginner Quiz</a></h4>
                                                        <div>
                                                            <span>
                                                                <span class="me-2 align-middle"><i class="fe fe-list"></i></span>
                                                                18 Questions
                                                            </span>
                                                            <span class="ms-2">
                                                                <span class="me-2 align-middle"><i class="fe fe-clock"></i></span>
                                                                15 Minutes
                                                            </span>
                                                            <a href={{ route('instructor.quiz.show'); }}" class="ms-2 text-body">
                                                                <span class="me-2 align-middle"><i class="fe fe-file-text"></i></span>
                                                                Result
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- icon -->
                                            <td>
                                                <div>
                                                    <a href="#" class="text-inherit"><i class="fe fe-settings"></i></a>
                                                    <a href="#" class="ms-2 link-danger"><i class="fe fe-trash-2"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- quiz img -->
                                                    <a href="#"><img src="{{ asset('assets/images/course/course-vue.jpg') }}" alt="course" class="rounded img-4by3-lg"></a>
                                                    <!-- quiz content -->
                                                    <div class="ms-3">
                                                        <h4 class="mb-2"><a href="{{ route('instructor.quiz.show'); }}" class="text-inherit">Vue.js Basic Quiz</a></h4>
                                                        <div>
                                                            <span>
                                                                <span class="me-2 align-middle"><i class="fe fe-list"></i></span>
                                                                26 Questions
                                                            </span>
                                                            <span class="ms-2">
                                                                <span class="me-2 align-middle"><i class="fe fe-clock"></i></span>
                                                                35 Minutes
                                                            </span>
                                                            <a href={{ route('instructor.quiz.show'); }}" class="ms-2 text-body">
                                                                <span class="me-2 align-middle"><i class="fe fe-file-text"></i></span>
                                                                Result
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <!-- icon -->
                                                <div>
                                                    <a href="#" class="text-inherit"><i class="fe fe-settings"></i></a>
                                                    <a href="#" class="ms-2 link-danger"><i class="fe fe-trash-2"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- quiz img -->
                                                    <a href="#"><img src="{{ asset('assets/images/course/course-html.jpg') }}" alt="course" class="rounded img-4by3-lg"></a>
                                                    <!-- quiz content -->
                                                    <div class="ms-3">
                                                        <h4 class="mb-2"><a href="{{ route('instructor.quiz.show'); }}" class="text-inherit">HTML 5 Basic Quiz</a></h4>
                                                        <div>
                                                            <span>
                                                                <span class="me-2 align-middle"><i class="fe fe-list"></i></span>
                                                                15 Questions
                                                            </span>
                                                            <span class="ms-2">
                                                                <span class="me-2 align-middle"><i class="fe fe-clock"></i></span>
                                                                30 Minutes
                                                            </span>
                                                            <a href={{ route('instructor.quiz.show'); }}" class="ms-2 text-body">
                                                                <span class="me-2 align-middle"><i class="fe fe-file-text"></i></span>
                                                                Result
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <!-- icon -->
                                                <div>
                                                    <a href="#" class="text-inherit"><i class="fe fe-settings"></i></a>
                                                    <a href="#" class="ms-2 link-danger"><i class="fe fe-trash-2"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Quiz Modal -->
                <div class="modal fade" id="addQuizQuestionModal" tabindex="-1" aria-labelledby="addQuizQuestionModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="modal-title" id="addQuizQuestionModalLabel">Add Quiz Question</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div>
                                    <form>
                                        <div class="mb-5">
                                            <h4 class="mb-3">General</h4>
                                            <div class="mb-3">
                                                <label class="form-label">Write your question</label>
                                                <input type="text" class="form-control" placeholder="Quiz title">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Question Type</label>
    
                                                <select class="form-select">
                                                    <option value="">Select Question Type</option>
                                                    <option value="Newest">Newest</option>
                                                    <option value="High Rated">High Rated</option>
                                                    <option value="Law Rated">Law Rated</option>
                                                    <option value="High Earned">High Earned</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="mb-3">Answer</h4>
                                            <div class="mb-2">
                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h5 class="mb-0 fw-normal">Choice 1</h5>
                                                    </div>
                                                    <div>
                                                        <div class="d-flex align-items-center lh-1">
                                                            <span>Correct answer</span>
                                                            <div class="form-check form-switch ms-2">
                                                                <input class="form-check-input me-0" type="checkbox" role="switch" id="flexSwitchCheckDefault" checked >
                                                                <label class="form-check-label" for="flexSwitchCheckDefault"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="text" placeholder="Write the answer" class="form-control">
                                            </div>
                                            <div class="mb-2">
                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h5 class="mb-0 fw-normal">Choice 2</h5>
                                                    </div>
                                                    <div>
                                                        <div class="d-flex align-items-center lh-1">
                                                            <span>Correct answer</span>
                                                            <div class="form-check form-switch ms-2">
                                                                <input class="form-check-input me-0" type="checkbox" role="switch" id="flexSwitchCheckDefaultTwo">
                                                                <label class="form-check-label" for="flexSwitchCheckDefaultTwo"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="text" placeholder="Write the answer" class="form-control">
                                            </div>
                                            <div class="mb-2">
                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h5 class="mb-0 fw-normal">Choice 3</h5>
                                                    </div>
                                                    <div>
                                                        <div class="d-flex align-items-center lh-1">
                                                            <span>Correct answer</span>
                                                            <div class="form-check form-switch ms-2">
                                                                <input class="form-check-input me-0" type="checkbox" role="switch" id="flexSwitchCheckDefaultThree">
                                                                <label class="form-check-label" for="flexSwitchCheckDefaultThree"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="text" placeholder="Write the answer" class="form-control">
                                            </div>
                                            <div class="mb-2">
                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h5 class="mb-0 fw-normal">Choice 4</h5>
                                                    </div>
                                                    <div>
                                                        <div class="d-flex align-items-center lh-1">
                                                            <span>Correct answer</span>
                                                            <div class="form-check form-switch ms-2">
                                                                <input class="form-check-input me-0" type="checkbox" role="switch" id="flexSwitchCheckDefaultFour">
                                                                <label class="form-check-label" for="flexSwitchCheckDefaultFour"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="text" placeholder="Write the answer" class="form-control">
                                            </div>
                                            <div class="mb-4">
                                                <label class="form-label">Point for this answer</label>
                                                <textarea class="form-control" placeholder="Give point to the answer" rows="3"></textarea>
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="button" class="btn btn-primary ms-2">Add Quiz</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.verified>