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

            <!-- Quiz Details -->
            <div class="col-lg-9 col-md-8 col-12">
              <!-- Card -->
              <div class="card mb-4">
                <!-- Card body -->
                <div class="card-body">
                  <!-- quiz -->
                  <div class="d-lg-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                      <!-- quiz img -->
                      <a href="#"><img src="{{ asset('assets/images/course/course-react.jpg') }}" alt="course" class="rounded img-4by3-lg" /></a>
                      <!-- quiz content -->
                      <div class="ms-3">
                        <h3 class="mb-2"><a href="#" class="text-inherit">React Basic Quiz</a></h3>
                        <div>
                          <span>
                            <span class="me-2 align-middle"><i class="fe fe-list"></i></span>
                            20 Questions
                          </span>
                          <span class="ms-2">
                            <span class="me-2 align-middle"><i class="fe fe-clock"></i></span>
                            18 Minutes
                          </span>
                          <span class="ms-2">
                            <span class="me-2 align-middle"><i class="fe fe-file-text"></i></span>
                            Result
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="d-none d-lg-block">
                      <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addQuizQuestionModal">Add new Questions</a>
                    </div>
                  </div>
                </div>
              </div>
              <!-- card -->
              <div class="card mb-4">
                <!-- card body -->
                <div class="card-body">
                  <h3 class="mb-3">React is mainly used for building ___.</h3>

                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" />
                        <label class="form-check-label" for="flexRadioDefault1">Database</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action bg-light">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" />
                        <label class="form-check-label" for="flexRadioDefault2">Connectivity</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3" />
                        <label class="form-check-label" for="flexRadioDefault3">User interface</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault4" />
                        <label class="form-check-label" for="flexRadioDefault4">Design Platform</label>
                      </div>
                    </div>
                  </div>
                  <!-- buttons -->
                  <div class="mt-3">
                    <a href="#" class="btn btn-outline-secondary">Edit</a>
                    <a href="#" class="btn btn-outline-danger ms-2">Delete</a>
                  </div>
                </div>
              </div>
              <!-- card -->
              <div class="card mb-4">
                <!-- card body -->
                <div class="card-body">
                  <h3 class="mb-3">The lifecycle methods are mainly used for ___.</h3>
                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault5" checked />
                        <label class="form-check-label" for="flexRadioDefault5">keeping track of event history</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action bg-light">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault6" />
                        <label class="form-check-label" for="flexRadioDefault6">enhancing components</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault7" />
                        <label class="form-check-label" for="flexRadioDefault7">freeing up resources</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault8" />
                        <label class="form-check-label" for="flexRadioDefault8">Design Platform</label>
                      </div>
                    </div>
                  </div>
                  <!-- buttons -->
                  <div class="mt-3">
                    <a href="#" class="btn btn-outline-secondary">Edit</a>
                    <a href="#" class="btn btn-outline-danger ms-2">Delete</a>
                  </div>
                </div>
              </div>
              <!-- card -->
              <div class="card mb-4">
                <!-- card body -->
                <div class="card-body">
                  <h3 class="mb-3">___ can be done while multiple elements need to be returned from a component.</h3>
                  <!-- button -->
                  <div class="d-grid mb-2" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="btnradio" id="btnradio1" checked />
                    <label class="btn btn-outline-light-primary text-dark-primary text-start" for="btnradio1">Abstraction</label>
                  </div>
                  <!-- button -->
                  <div class="d-grid mb-2">
                    <input type="radio" class="btn-check" name="btnradio" id="btnradio2" />
                    <label class="btn btn-outline-light-primary text-dark-primary text-start" for="btnradio2">Packing</label>
                  </div>
                  <!-- button -->
                  <div class="d-grid mb-2">
                    <input type="radio" class="btn-check" name="btnradio" id="btnradio3" />
                    <label class="btn btn-outline-light-primary text-dark-primary text-start" for="btnradio3">Insulation</label>
                  </div>
                  <!-- button -->
                  <div class="d-grid mb-2">
                    <input type="radio" class="btn-check" name="btnradio" id="btnradio4" />
                    <label class="btn btn-outline-light-primary text-dark-primary text-start" for="btnradio4">Wrapping</label>
                  </div>
                </div>
              </div>
              <!-- card -->
              <div class="card mb-4">
                <!-- card body -->
                <div class="card-body">
                  <h3 class="mb-3">What’s the difference between a 301 and a 302 redirect?</h3>
                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="flexCheckboxDefault" id="flexCheckboxDefault5" checked />
                        <label class="form-check-label" for="flexCheckboxDefault5">301 is used for a temporary page redirection, 302 for a redirection block</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action bg-light">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="flexCheckboxDefault" id="flexCheckboxDefault6" />
                        <label class="form-check-label" for="flexCheckboxDefault6">301 is used for a permanent page redirection, 302 for a temporary redirection</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="flexCheckboxDefault" id="flexCheckboxDefault7" />
                        <label class="form-check-label" for="flexCheckboxDefault7">301 is used for a page redirection block, 302 for a permanent redirection</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="flexCheckboxDefault" id="flexCheckboxDefault8" />
                        <label class="form-check-label" for="flexCheckboxDefault8">301 is used for a temporary page redirection, 302 for a permanent redirection</label>
                      </div>
                    </div>
                  </div>
                  <!-- button -->
                  <div class="mt-3">
                    <a href="#" class="btn btn-outline-secondary">Edit</a>
                    <a href="#" class="btn btn-outline-danger ms-2">Delete</a>
                  </div>
                </div>
              </div>
              <!-- card -->
              <div class="card mb-4">
                <!-- card body -->
                <div class="card-body">
                  <h3 class="mb-3">Is React a programming language?</h3>
                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault9" />
                        <label class="form-check-label" for="flexRadioDefault9">Yes</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action bg-light">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault10" />
                        <label class="form-check-label" for="flexRadioDefault10">No</label>
                      </div>
                    </div>
                  </div>
                  <!-- button -->
                  <div class="mt-3">
                    <a href="#" class="btn btn-outline-secondary">Edit</a>
                    <a href="#" class="btn btn-outline-danger ms-2">Delete</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>
</x-layout.verified>