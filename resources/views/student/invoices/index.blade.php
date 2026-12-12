<x-layout.verified>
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
                        <div class="card-header border-bottom-0">
                            <h3 class="mb-0">Invoices</h3>
                            <p class="mb-0">You can find all of your order Invoices.</p>
                        </div>

                        <!-- Table -->
                        <div class="table-invoice table-responsive">
                            <table class="table mb-0 text-nowrap table-centered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1008</a></td>
                                        <td>17 April 2024, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td><span class="badge bg-danger">Due</span></td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1007</a></td>
                                        <td>17 April 2024, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td>
                                            <span class="badge bg-success">Complete</span>
                                        </td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1006</a></td>
                                        <td>17 Feb 2024, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td>
                                            <span class="badge bg-success">Complete</span>
                                        </td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1005</a></td>
                                        <td>17 January 2024, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td><span class="badge bg-success">Complete</span></td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1004</a></td>
                                        <td>17 Dec 2023, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td><span class="badge bg-success">Complete</span></td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1003</a></td>
                                        <td>17 Nov 2023, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td><span class="badge bg-success">Complete</span></td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1002</a></td>
                                        <td>17 Oct 2023, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td><span class="badge bg-success">Complete</span></td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('student.invoices.show') }}">#1001</a></td>
                                        <td>17 Sept 2023, 10:45pm</td>
                                        <td>$39.00</td>
                                        <td><span class="badge bg-success">Complete</span></td>
                                        <td>
                                            <a href="{{ asset('assets/images/pdf/invoiceFile.pdf') }}" class="fe fe-download" download></a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.verified>