<x-layout.verified>
    <!-- Page Content -->
    <section class="pt-5 pb-5">
        <div class="container">

            <div class="row align-items-center">
                <x-user-info />
            </div>

            <!-- Content -->
            <div class="row mt-0 mt-md-4">
                <!-- Side navbar -->
                <div class="col-lg-3 col-md-4 col-12">
                    @include('student._nav')
                </div>

                <div class="col-lg-9 col-md-8 col-12">
                    <!-- Card -->
                    <div class="card mb-4">
                        <!-- Card header -->
                        <div class="card-header">
                            <div class="mb-lg-0 mb-3">
                                <h3 class="mb-1">Billing Address</h3>
                                <span>Changes to your billing infomration will take effect starting with scheduled payment and will be refelected on your next invoice.</span>
                            </div>
                        </div>
                        <!-- Card body -->
                        <div class="card-body">
                            <!-- List group -->
                            <ul class="list-group list-group-flush mb-4">
                                <!-- Billing Address #1  -->
                                <li class="list-group-item px-0 pt-0 pb-4">
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-check">
                                                <input type="radio" id="customRadio1" name="customRadio" class="form-check-input" checked />
                                                <label class="form-check-label" for="customRadio1">
                                                    <span class="h4">Billing Address #1</span>
                                                    <span class="d-block">424 Off Shantumbu Road, Chalala, Lusaka</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#" class="btn btn-outline-secondary btn-sm">Edit Address</a>
                                        </div>
                                    </div>
                                </li>
                                <!-- Billing Address #2 -->
                                <li class="list-group-item px-0 py-4 border-bottom">
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-check">
                                                <input type="radio" id="customRadio2" name="customRadio" class="form-check-input" />
                                                <label class="form-check-label" for="customRadio2">
                                                    <span class="h4">Billing Address #2</span>
                                                    <span class="d-block">2403/M/L 1st. Street, Ibex Hill, Lusaka</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#" class="btn btn-outline-secondary btn-sm">Edit Address</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <!-- Add New Address Button -->
                            <a href="#" class="btn btn-primary mb-5">Add New Address</a>
                            <p class="mb-0">Your text location determines the taxes that are applied to yout bill.</p>
                            <a href="#">How do I correct my tax location?</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.verified>