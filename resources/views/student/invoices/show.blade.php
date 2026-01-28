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
                
                <!-- Invoice Items -->
                <div class="col-lg-9 col-md-8 col-12">
                    <!-- Card -->
                    <div class="card border-0" id="invoice">
                        <!-- Card body -->
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-6">
                                <div>
                                    <x-swena-icon />
                                    <h4 class="mb-0">Swena Courses</h4>
                                    <small>INVOICE ID: #1001</small>
                                </div>
                                <div>
                                    <a href="#" class="print-link no-print"><i class="fe fe-printer"></i></a>
                                </div>
                            </div>

                            <!-- Row  -->
                            <div class="row">
                                <!-- Invoice From -->
                                <div class="col-md-8 col-12">
                                    <span class="fs-6">Invoice From</span>
                                    <h5 class="mb-3">Swena Star Limited</h5>
                                    <p>
                                        433 Off Nationalist Rd
                                        <br >
                                        Kamwala South, Lusaka
                                        <br >
                                        10101 Zambia
                                    </p>
                                </div>

                                <!-- Invoice To -->
                                <div class="col-md-4 col-12">
                                    <span class="fs-6">Invoice To</span>
                                    <h5 class="mb-3">Jorge Fisher</h5>
                                    <p>
                                        775 Rolling Green Rd
                                        <br >
                                        Undefined Orange, Oklahoma
                                        <br >
                                        45785 United States
                                    </p>
                                </div>
                            </div>

                            <!-- Row -->
                            <div class="row mb-5">
                                <div class="col-8">
                                    <span class="fs-6">INVOICED ID</span>
                                    <h6 class="mb-0">#1001</h6>
                                </div>
                                <div class="col-4">
                                    <span class="fs-6">Due Date</span>
                                    <h6 class="mb-0">20 August 2024</h6>
                                </div>
                            </div>
                            <!-- Table -->
                            <div class="table-responsive mb-8">
                                <table class="table mb-0 text-nowrap table-borderless">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item</th>
                                            <th>Quantity</th>
                                            <th>Unit Price</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-dark">
                                            <td>
                                                Monthly
                                                <span class="fs-6">(1 Jun,2024 to 1 Jul, 2024)</span>
                                            </td>
                                            <td>1</td>
                                            <td>$39.00</td>
                                            <td>$39.00</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="text-dark">
                                            <td colspan="2"></td>
                                            <td colspan="1" class="pb-0">Total</td>
                                            <td class="pb-0">$39.00</td>
                                        </tr>
                                        <tr class="text-dark">
                                            <td colspan="2"></td>
                                            <td colspan="1" class="py-0">Net Amount</td>
                                            <td class="py-0">$37.00</td>
                                        </tr>
                                        <tr class="text-dark">
                                            <td colspan="2"></td>
                                            <td colspan="1" class="pt-0">Tax*</td>
                                            <td class="pt-0">$2.00</td>
                                        </tr>
                                        <tr class="text-dark">
                                            <td colspan="2"></td>
                                            <td colspan="1" class="border-top py-1 fw-bold">Grand Total</td>
                                            <td class="border-top py-1 fw-bold">$478.50</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- Short note -->
                            <p class="border-top pt-3 mb-0">Notes: Invoice was created on a computer and is valid without the signature and seal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.verified>