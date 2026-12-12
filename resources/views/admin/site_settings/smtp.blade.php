<x-layout.admin>
    <!-- Page header -->
    <section class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="border-bottom pb-3 mb-3">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-1 h2 fw-bold">SMTP Server Setting</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="#">Setting</a></li>
                                <li class="breadcrumb-item active" aria-current="page">SMTP Server Setting</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card mb-4">
                    <!-- Card header -->
                    <div class="card-header">
                        <h4 class="mb-0">SMTP Server Setting</h4>
                    </div>

                    <!-- Card body -->
                    <div class="card-body">
                        <!-- Form -->
                        <form class="row">
                            <!-- Name -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="senderName" class="form-label">Sendere’s Name</label>
                                <input class="form-control" id="senderName" placeholder="Swena" type="text" required />
                            </div>

                            <!-- Address -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="address" class="form-label">
                                    Mail Address
                                    <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" id="address" placeholder="Address here" type="text" required />
                            </div>

                            <!-- Mail driver -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="mailDriver" class="form-label">
                                    Mail Driver (SMTP, Mail)
                                    <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" id="mailDriver" placeholder="e.g.smtp,gmail.com" type="text" required />
                            </div>
                            
                            <!-- Username -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="userName" class="form-label">
                                    Mail Username
                                    <span class="text-danger">*</span>
                                    (info@swenastar.com)
                                </label>
                                <input class="form-control" id="userName" placeholder="e.g.smtp,gmail.com" type="text" required />
                            </div>

                            <!-- Host -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="mailHost" class="form-label">
                                    Mail Host
                                    <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" id="mailHost" placeholder="smtp,gmail.io" type="text" required />
                            </div>

                            <!-- Password -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="mailPassword" class="form-label">
                                    Mail Password
                                    <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" id="mailPassword" placeholder="*****************" type="password" required />
                            </div>

                            <!-- Port number -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="mailPort" class="form-label">
                                    Mail Port Number
                                    <span class="text-danger">*</span>
                                </label>
                                <input class="form-control" id="mailPort" placeholder="e.g. 465, 587" type="text" required />
                            </div>

                            <!-- Encryption -->
                            <div class="mb-3 col-12 col-md-12 col-lg-6">
                                <label for="mailEncryption" class="form-label">Mail Encryption (TLS / SSL)</label>
                                <input class="form-control" id="mailEncryption" placeholder="tls" type="text" required />
                            </div>

                            <!-- Button -->
                            <div class="col-12 col-md-12 col-lg-6">
                                <button class="btn btn-primary" type="submit">Save</button>
                                <a href="#" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.admin>