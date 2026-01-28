<x-layout.admin>
    <!-- Container fluid -->
    <section class="container-fluid p-4">
        <div class="row">
            <!-- Page Header -->
            <div class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-12">
                <div class="border-bottom pb-3 mb-3">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-1 h2 fw-bold">Social Network</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="#">Setting</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Social Network</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-12">
                <!-- Card -->
                <div class="card mb-4">
                    <!-- Card header -->
                    <div class="card-header">
                        <h4 class="mb-0">Social Network</h4>
                    </div>

                    <!-- Card body -->
                    <div class="card-body">
                        <!-- Form -->
                        <form>
                            <!-- Facebook -->
                            <div class="mb-3 mb-4">
                                <label for="facebookPage" class="form-label">
                                    Facebook Page ID
                                    <small>(ex. https://www.facebook.com/swenastar)</small>
                                </label>
                                <input class="form-control" id="facebookPage" placeholder="swenastar " type="text" required />
                            </div>

                            <!-- Twitter -->
                            <div class="mb-3 mb-4">
                                <label for="twitterPage" class="form-label">
                                    Twitter Username
                                    <small>(Enter your website description below)</small>
                                </label>
                                <input class="form-control" id="twitterPage" placeholder="swenastar " type="text" required />
                            </div>

                            <!-- Youtube -->
                            <div class="mb-3 mb-4">
                                <label for="youtubePage" class="form-label">
                                    YouTube Channel Name
                                    <small>(ex. https://www.youtube.com/swenastar)</small>
                                </label>
                                <input class="form-control" id="youtubePage" placeholder="swenastar " type="text" required />
                            </div>

                            <!-- Instagram -->
                            <div class="mb-3 mb-4">
                                <label for="instaPage" class="form-label">
                                    Instagram Username
                                    <small>(ex.https://www.instagram.com/swenastar)</small>
                                </label>
                                <input class="form-control" id="instaPage" placeholder="swenastar " type="text" required />
                            </div>

                            <!-- Button -->
                            <button type="submit" class="btn btn-primary">Update Settings</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.admin>