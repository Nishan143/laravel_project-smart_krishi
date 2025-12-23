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
                            <img src="{{ asset('contents/website') }}/images/brack bank.png" alt="Bank asia"
                                class="img-fluid">
                        </div>
                        <h1 class="main-heading display-5">ব্র্যাক ব্যাংক (BRAC Bank)</h1>
                    </div>
                </div>

                <div class="row content-section justify-content-center">
                    <div class="col-12 col-lg-8">

                        <div class="mb-5">
                            <h3 class="sub-heading"><i class="fa-solid fa-handshake-angle me-2"></i>কার্যক্রম</h3>
                            <p class="lead text-dark mt-3">
                                ব্র্যাক ব্যাংক টেকসই কৃষি অর্থায়নে জোর দেয় এবং গ্রামীণ অর্থনীতিকে শক্তিশালী করার জন্য
                                ঋণ বিতরণ করে। গত দুই বছরে (তথ্য অনুযায়ী) ৮,৫০০ এর বেশি কৃষক পরিবারকে প্রায় ৫৯ কোটি ৩৯
                                লাখ টাকা ঋণ বিতরণ করেছে। এছাড়া, কৃষকদের সমবায় প্রতিষ্ঠানগুলোকেও সুবিধা দেওয়া হচ্ছে এবং
                                ক্ষুদ্র ও প্রান্তিক কৃষকদের জীবিকা উন্নয়নে সহায়তা করা হচ্ছে।
                            </p>
                        </div>

                        <div class="mb-5">
                            <h3 class="sub-heading"><i class="fa-solid fa-leaf me-2"></i>উল্লেখযোগ্য স্কিম</h3>
                            <ul class="list-group list-group-flush mt-3 info-list">
                                <li class="list-group-item bg-transparent">
                                    <i class="fa-solid fa-cow me-2 text-info"></i>
                                    গবাদিপশু মোটাতাজাকরণ।
                                </li>
                                <li class="list-group-item bg-transparent">
                                    <i class="fa-solid fa-seedling me-2 text-success"></i>
                                    বিভিন্ন ফসল চাষ: হলুদ, ভুট্টা, পেঁয়াজ, আলু, ধান, বাদাম, সয়াবিন, মরিচ, রসুন ইত্যাদি।
                                </li>
                                <li class="list-group-item bg-transparent">
                                    <i class="fa-solid fa-water me-2 text-primary"></i>
                                    কাঁকড়া চাষ ও জলবায়ু-সহনশীল কৃষি অর্থায়ন।
                                </li>
                            </ul>
                        </div>

                        <div class="mb-5">
                            <h3 class="sub-heading"><i class="fa-solid fa-building-columns me-2"></i>যোগাযোগ</h3>
                            <div class="contact-info mt-3">
                                <p class="text-muted">
                                    <i class="fa-solid fa-location-dot me-2"></i>প্রধান কার্যালয়: ব্র্যাক ব্যাংক টাওয়ার,
                                    ১ গুলশান এভিনিউ, ঢাকা-১২১২
                                </p>
                                <p class="text-muted">
                                    <i class="fa-solid fa-phone me-2"></i>হটলাইন: ১৬২২১ / ০৯৬৬৬৭৭০০১১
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
                                    <li>জাতীয় পরিচয়পত্র (NID): সত্যায়িত ফটোকপি। NID না থাকলে জন্ম সনদ বা পাসপোর্ট।
                                    </li>
                                    <li>ঠিকানার প্রমাণপত্র: বর্তমান ও স্থায়ী ঠিকানা সংবলিত পৌরসভা/ইউনিয়ন পরিষদ কর্তৃক
                                        প্রদত্ত সার্টিফিকেট।</li>
                                    <li>আবেদনপত্র: ব্যাংকের নির্ধারিত ফর্মে পূরণ করা আবেদনপত্র।</li>
                                    <li>অন্যান্য ঘোষণা: অন্য কোনো ব্যাংক/আর্থিক প্রতিষ্ঠানে ঋণ নেই মর্মে ঘোষণাপত্র
                                        (স্ট্যাম্প
                                        পেপারে)।
                                    </li>
                                    <li>জামিনদার: জামিনদারদের ছবি ও NID-এর সত্যায়িত ফটোকপি (প্রয়োজনীয় ক্ষেত্রে)।
                                    </li>
                                </ul>

                                <h4 class="document-heading mb-3"><i class="fa-solid fa-seedling me-2"></i>
                                    জমি/প্রকল্প
                                    সংক্রান্ত কাগজপত্র</h4>
                                <ul class="document-list">
                                    <li>জমির মালিকানা দলিল: সি. এস/এস. এ/আর. এস/বি. আর. এস/বি. এস খতিয়ান (পর্চা)।</li>
                                    <li>খাজনা পরিশোধের দাখিলা: হাল সনের খাজনা পরিশোধের দাখিলার সত্যায়িত ফটোকপি।</li>
                                    <li>দলিল ও খতিয়ান: জামানত দিতে হলে সেটির দলিলপত্রাদি/পর্চা/খারিজ খতিয়ানের সত্যায়িত
                                        ফটোকপি।
                                    </li>
                                    <li>প্রকল্পের বিস্তারিত বিবরণ: প্রকল্পের ঠিকানা, নতুন প্রকল্প হলে আগামী ২ বছরের সম্ভাব্য
                                        আয়-ব্যয় বিবরণী।</li>
                                    <li>ট্রেড লাইসেন্স: প্রযোজ্য ক্ষেত্রে হালনাগাদ ট্রেড লাইসেন্সের ফটোকপি (প্রকল্প ঋণ)।
                                    </li>
                                </ul>

                                <h4 class="document-heading mb-3"><i class="fa-solid fa-wheat-awn me-2"></i> স্বল্প
                                    পরিমাণের শস্য ঋণ</h4>
                                <ul class="document-list">
                                    <li>ফরম ও ফি: স্বল্প পরিমাণের শস্য ঋণের ক্ষেত্রে (যেমন ১০,০০০ টাকার নিচে) ফরম কেনার ফি
                                        লাগে না। তবে বেশি হলে সামান্য ফি প্রযোজ্য।</li>
                                    <li>জামানত: উৎপাদিত শস্য ও মজুদ শস্যাবলী। (অধিকাংশ ক্ষেত্রে ৫ একর পর্যন্ত জমির জন্য
                                        জামানতবিহীন)।</li>
                                </ul>
                            </div>

                            <div class="col-lg-6">
                                <h4 class="document-heading mb-3" style="color: #38761d;"><i
                                        class="fa-solid fa-sack-dollar me-2"></i>
                                    কৃষি ঋণের সর্বোচ্চ সীমা (Maximum
                                    Loan
                                    Limit)</h4>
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
                                            <td>এটি নির্ধারিত উৎপাদন পরিকল্পনা অনুযায়ী বিতরণ করা হয়। সাধারণত, ৫ লাখ টাকা
                                                পর্যন্ত জামানতবিহীন ঋণ দেওয়া হয় (তবে সীমা ব্যাংকের নীতিমালায় ভিন্ন হতে
                                                পারে)।</td>
                                        </tr>
                                        <tr>
                                            <td> মৎস্য ঋণ (চিংড়ি ঘের) </td>
                                            <td>প্রকল্প ভেদে সর্বোচ্চ ২ কোটি টাকা পর্যন্ত হতে পারে।</td>
                                        </tr>
                                        <tr>
                                            <td> পোল্ট্রি ও ডেইরী (ফার্ম) </td>
                                            <td>হাউসহোল্ড পর্যায়ে ১০-১৫ হাজার টাকা পর্যন্ত। ফার্ম বা বড় প্রকল্প হলে কয়েক
                                                কোটি টাকা পর্যন্ত ঋণ প্রদান করা হয়।</td>
                                        </tr>
                                        <tr>
                                            <td> জামানতবিহীন ঋণ </td>
                                            <td>ক্ষুদ্র, প্রান্তিক ও বর্গাচাষী কৃষকদের মধ্যে (৫.০০ একর পর্যন্ত) সাধারণত ২
                                                লক্ষ
                                                থেকে ৫ লক্ষ টাকা পর্যন্ত জামানতবিহীন ঋণ দেওয়া হয়।</td>
                                        </tr>
                                        <tr>
                                            <td> জাতীয় লক্ষ্যমাত্রা </td>
                                            <td>বাংলাদেশ ব্যাংক কর্তৃক সকল বাণিজ্যিক ব্যাংকের জন্য কৃষি ও পল্লী ঋণের
                                                সম্মিলিত
                                                লক্ষ্যমাত্রা ধার্য করা হয় (যেমন: ২০২৫-২৬ অর্থবছরের জন্য ৩৯ হাজার কোটি
                                                টাকা)।</td>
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
                            <div class="col-md-4 mb-2"><a href="{{ url('dashboards/bank/asia') }}"
                                    class="btn btn-outline-success w-100"><i class="fa-solid fa-bank me-2"></i> ব্যাংক
                                    এশিয়া</a></div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
@endsection
