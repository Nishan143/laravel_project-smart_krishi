@extends('website.layouts.website')
@section('content')
    <section class="blog_part py-5" id="blog_sec">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <div class="common_heading">
                        <h3> 🌾 ব্যাংকভিত্তিক কৃষি ঋণ (Krishi Rin) তথ্য </h3>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="row header-section text-center">
                    <div class="col-12">
                        <div class="logo-container">
                            <img src="{{ asset('contents/website') }}/images/prime bank 22.png" alt="Bank asia"
                                class="img-fluid">
                        </div>
                        <h1 class="main-heading display-5">প্রাইম ব্যাংক লিমিটেড (Prime Bank Limited)</h1>
                    </div>
                </div>

                <div class="row content-section justify-content-center">
                    <div class="col-12 col-lg-8">

                        <div class="mb-5">
                            <h3 class="sub-heading"><i class="fa-solid fa-handshake-angle me-2"></i>কার্যক্রম</h3>
                            <p class="lead text-dark mt-3">
                                প্রাইম ব্যাংক কৃষি খাতে বিভিন্ন ধরনের প্রকল্প-ভিত্তিক ও সাধারণ ঋণ প্রদান করে।
                            </p>
                            <p class="mt-2 text-muted">
                                যোগ্যতা: কৃষি কাজে সরাসরি নিয়োজিত প্রকৃত কৃষক, ক্ষুদ্র কৃষক, এবং নারী কৃষকরা
                                অগ্রাধিকার পান।
                            </p>
                        </div>

                        <div class="mb-5">
                            <h3 class="sub-heading"><i class="fa-solid fa-leaf me-2"></i>কৃষি ঋণের প্রকারভেদ</h3>
                            <ul class="list-group list-group-flush mt-3 info-list">
                                <li class="list-group-item bg-transparent">
                                    <i class="fa-solid fa-wheat-awn me-2 text-warning"></i>
                                    শস্য ঋণ (Crop Loan): শস্য উৎপাদনের জন্য ঋণ।
                                </li>
                                <li class="list-group-item bg-transparent">
                                    <i class="fa-solid fa-fish me-2 text-primary"></i>
                                    মৎস্য ঋণ (Fishery Loan): পারিবারিকভাবে/পুকুরের পরিমাণ অনুযায়ী দেওয়া হয়। চিংড়ি
                                    ঘের অনুযায়ী সর্বোচ্চ ২ কোটি টাকা পর্যন্ত ঋণ দেওয়া হতে পারে। সুদের হার ৮% ।
                                </li>
                                <li class="list-group-item bg-transparent">
                                    <i class="fa-solid fa-drumstick-bite me-2 text-danger"></i>
                                    পোল্ট্রি ঋণ (Poultry Loan): পোল্ট্রি বার্ডস (লেয়ার, ব্রয়লার, দেশী মুরগী)
                                    অনুযায়ী ঋণ দেওয়া হয়। ফার্ম হলে কোটি টাকা পর্যন্ত ঋণ প্রদান করা হতে পারে।
                                </li>
                                <li class="list-group-item bg-transparent">
                                    <i class="fa-solid fa-cow me-2 text-info"></i>
                                    ডেইরী ঋণ (Dairy Loan): দুগ্ধ গাভী, হালচাষ করা গরু, বা মহিষের জন্য ঋণ।
                                </li>
                            </ul>
                        </div>

                        <div class="mb-5">
                            <h3 class="sub-heading"><i class="fa-solid fa-building-columns me-2"></i>যোগাযোগ</h3>
                            <div class="contact-info mt-3">
                                <p class="text-muted">
                                    <i class="fa-solid fa-location-dot me-2"></i>প্রধান কার্যালয়/শাখা: প্রধান
                                    কার্যালয়ের ঠিকানা জানতে ওয়েবসাইটের "শাখা তালিকা" দেখুন।
                                </p>
                                <p class="text-muted">
                                    <i class="fa-solid fa-phone me-2"></i>হটলাইন: ১৬২১৬
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <div class="document-section p-4 border rounded shadow-lg" style="background-color: #d9ead3;">
                        <h3 class="text-center mb-4" style="color: #38761d;"><i
                                class="fa-solid fa-file-circle-check me-2"></i> কৃষি
                            ঋণের বিস্তারিত তথ্য
                            (প্রয়োজনীয় কাগজপত্র, সর্বোচ্চ সীমা ও যোগাযোগ)</h3>
                        <div class="row">

                            <div class="col-lg-6">
                                <h4 class="document-heading mb-3"><i class="fa-solid fa-users me-2"></i> ব্যক্তিগত
                                    কাগজপত্র</h4>
                                <ul class="document-list">
                                    <li>আবেদনকারীর ছবি: সদ্য তোলা ৩ কপি সত্যায়িত ছবি।</li>
                                    <li>জাতীয় পরিচয়পত্র (NID): সত্যায়িত ফটোকপি। NID না থাকলে জন্ম সনদ/পাসপোর্ট।</li>
                                    <li>ঠিকানার প্রমাণপত্র: পৌরসভা/ইউনিয়ন পরিষদ কর্তৃক প্রদত্ত সার্টিফিকেট।</li>
                                    <li>আবেদনপত্র: ব্যাংকের নির্ধারিত ফর্মে পূরণ করা আবেদনপত্র।</li>
                                    <li>অন্যান্য ঘোষণা: অন্য কোনো ব্যাংক/আর্থিক প্রতিষ্ঠানে ঋণ নেই মর্মে ঘোষণাপত্র
                                        (স্ট্যাম্প
                                        পেপারে)।</li>
                                    <li>জামিনদার: জামিনদারদের ছবি ও NID-এর সত্যায়িত ফটোকপি (প্রয়োজনীয় ক্ষেত্রে)।</li>
                                </ul>

                                <h4 class="document-heading mb-3"><i class="fa-solid fa-seedling me-2"></i>
                                    জমি/প্রকল্প সংক্রান্ত কাগজপত্র</h4>
                                <ul class="document-list">
                                    <li>জমির মালিকানা দলিল: সি. এস/এস. এ/আর. এস/বি. আর. এস/বি. এস খতিয়ান (পর্চা)।</li>
                                    <li>খাজনা পরিশোধের দাখিলা: হাল সনের খাজনা পরিশোধের দাখিলার সত্যায়িত ফটোকপি।</li>
                                    <li>জামানতের দলিল ও খতিয়ান: (প্রযোজ্য ক্ষেত্রে) খারিজ খতিয়ানের সত্যায়িত ফটোকপি।
                                    </li>
                                    <li>প্রকল্পের বিস্তারিত বিবরণ: প্রকল্পের ঠিকানা, নতুন প্রকল্প হলে আগামী ২ বছরের সম্ভাব্য
                                        আয়-ব্যয় বিবরণী।</li>
                                    <li>ট্রেড লাইসেন্স: (প্রকল্প ঋণের জন্য) হালনাগাদ ট্রেড লাইসেন্সের ফটোকপি।</li>
                                </ul>

                                <h4 class="document-heading mb-3"><i class="fa-solid fa-wheat-awn me-2"></i> স্বল্প
                                    পরিমাণের শস্য ঋণ</h4>
                                <ul class="document-list">
                                    <li>ফরম ও ফি: সাধারণত ১০,০০০ টাকার নিচের ঋণের জন্য ফরম ফি লাগে না।</li>
                                    <li>জামানত: উৎপাদিত শস্য ও মজুদ শস্যাবলী। (৫ একর পর্যন্ত জমির জন্য জামানতবিহীন হতে পারে
                                        )।</li>
                                </ul>
                                <blockquote class="blockquote mt-4 text-center border-start border-success border-4 p-2"
                                    style="font-size: 0.9rem;">
                                    <p class="mb-0 text-muted">গুরুত্বপূর্ণ পরামর্শ: ঋণ মঞ্জুরকারী কর্মকর্তার নিকট থেকে
                                        আবেদনের জন্য প্রয়োজনীয় কাগজপত্রের চূড়ান্ত তালিকা সংগ্রহ করাই উত্তম।</p>
                                </blockquote>
                            </div>

                            <div class="col-lg-6">
                                <h4 class="document-heading mb-3" style="color: #38761d;"><i
                                        class="fa-solid fa-sack-dollar me-2"></i>
                                    কৃষি ঋণের সর্বোচ্চ সীমা (Maximum
                                    Loan Limit)</h4>
                                <table class="loan-max-limit-table table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ঋণের প্রকার</th>
                                            <th>সর্বোচ্চ সীমার সাধারণ ধারণা</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td> শস্য ঋণ </td>
                                            <td>নির্ধারিত উৎপাদন পরিকল্পনা অনুযায়ী। সাধারণত, ৫ লাখ টাকা পর্যন্ত
                                                জামানতবিহীন ঋণ দেওয়া হয় (তবে সীমা ব্যাংকের নীতিমালায় ভিন্ন হতে পারে)
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> মৎস্য ঋণ (চিংড়ি ঘের) </td>
                                            <td>প্রকল্প ভেদে সর্বোচ্চ ২ কোটি টাকা পর্যন্ত হতে পারে।</td>
                                        </tr>
                                        <tr>
                                            <td> পোল্ট্রি ও ডেইরী (ফার্ম) </td>
                                            <td>হাউসহোল্ড পর্যায়ে স্বল্প পরিমাণ (১০-১৫ হাজার টাকা পর্যন্ত)। ফার্ম বা
                                                বড় প্রকল্প হলে কয়েক কোটি টাকা পর্যন্ত ঋণ প্রদান করা হয়।</td>
                                        </tr>
                                        <tr>
                                            <td> জামানতবিহীন ঋণ </td>
                                            <td>ক্ষুদ্র, প্রান্তিক ও বর্গাচাষী কৃষকদের জন্য সাধারণত ২ লক্ষ থেকে ৫ লক্ষ
                                                টাকা পর্যন্ত (৫.০০ একর পর্যন্ত জমির জন্য)।</td>
                                        </tr>
                                        <tr>
                                            <td> জাতীয় লক্ষ্যমাত্রা </td>
                                            <td>বাংলাদেশ ব্যাংক কর্তৃক নির্ধারিত (যেমন: ২০২৫-২৬ অর্থবছরের জন্য ৩৯ হাজার
                                                কোটি টাকা)।</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <div class="p-4 border rounded text-center" style="background-color: #f2f2f2;">
                        <h4 style="color: #783f04;"><i class="fa-solid fa-map-location-dot me-2"></i> সকল ব্যাংকের
                            শাখা অনুসন্ধানের লিঙ্ক </h4>
                        <p class="text-muted">আপনার জেলার নির্দিষ্ট শাখার ঠিকানা জানতে নিচের লিঙ্কগুলিতে ক্লিক করে
                            ব্যাংকের ওয়েবসাইটে যান:</p>
                           <div class="row">
                            <div class="col-md-4 mb-2"><a href="{{ url('dashboards/bank/agrani') }}"
                                    class="btn btn-outline-success w-100"><i class="fa-solid fa-bank me-2"></i> অগ্রণী
                                    ব্যাংক</a></div>
                            <div class="col-md-4 mb-2"><a href="{{ url('dashboards/bank/sonali') }}"
                                    class="btn btn-outline-success w-100"><i class="fa-solid fa-bank me-2"></i> সোনালী
                                    ব্যাংক</a></div>
                            <div class="col-md-4 mb-2"><a href="{{ url('dashboards/bank/janata') }}"
                                    class="btn btn-outline-success w-100"><i class="fa-solid fa-bank me-2"></i> জনতা
                                    ব্যাংক</a></div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
@endsection
