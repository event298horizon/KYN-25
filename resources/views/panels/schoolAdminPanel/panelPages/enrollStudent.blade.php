@extends('panels.schoolAdminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="app-main__inner">
        <div class="">
            <div class="tab-content">
                <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12" style="padding: 0px !important;">
                            <div class="main-card mb-3 card">
                                <div class="card-header-tab card-header">
                                    <div class="card-header-title">
                                        <i class="header-icon fa-solid fa-bars-staggered icon-gradient bg-love-kiss"> </i>
                                        Enroll Learner
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">

                                        <style>
                                            * {
                                                margin: 0;
                                                padding: 0;
                                                box-sizing: border-box;
                                                font-family: Arial, sans-serif;
                                            }

                                            body {
                                                background-color: #f8f9fa;
                                                padding: 20px;
                                            }

                                            .container {
                                                max-width: 900px;
                                                background: #fff;
                                                padding: 20px;
                                                border-radius: 10px;
                                                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                                                margin: auto;
                                            }

                                            h5 {
                                                display: flex;
                                                justify-content: space-between;
                                                align-items: center;
                                                font-size: 18px;
                                                margin-bottom: 10px;
                                            }

                                            .search-icon {
                                                cursor: pointer;
                                                font-size: 16px;
                                            }

                                            .form-group {
                                                display: flex;
                                                flex-direction: column;
                                                margin-bottom: 15px;
                                            }

                                            .form-group label {
                                                font-weight: bold;
                                                margin-bottom: 5px;
                                            }

                                            .form-group input,
                                            .form-group select,
                                            .form-group textarea {
                                                width: 100%;
                                                padding: 10px;
                                                border: 1px solid #ccc;
                                                border-radius: 5px;
                                                font-size: 14px;
                                            }

                                            .input-group {
                                                display: flex;
                                                align-items: center;
                                            }

                                            .input-group span {
                                                padding: 10px;
                                                background: #e9ecef;
                                                border: 1px solid #ccc;
                                                border-right: none;
                                                border-radius: 5px 0 0 5px;
                                            }

                                            .input-group input {
                                                flex: 1;
                                                border-left: none;
                                                border-radius: 0 5px 5px 0;
                                            }

                                            .tags {
                                                display: flex;
                                                gap: 8px;
                                                flex-wrap: wrap;
                                                margin-top: 5px;
                                            }

                                            .tags span {
                                                background: #e9ecef;
                                                padding: 5px 10px;
                                                border-radius: 20px;
                                                font-size: 14px;
                                                cursor: pointer;
                                            }

                                            .note {
                                                font-size: 12px;
                                                color: gray;
                                                margin-top: 5px;
                                            }

                                            hr {
                                                margin: 20px 0;
                                                border: 0.5px solid #ddd;
                                            }

                                            .row {
                                                display: flex;
                                                gap: 20px;
                                            }

                                            .col {
                                                flex: 1;
                                            }

                                            @media (max-width: 600px) {
                                                .row {
                                                    flex-direction: column;
                                                }
                                            }
                                        </style>

                                        <div class="container">
                                            <h5>Learner details <span class="search-icon">🔍 Search</span></h5>

                                            <div class="row">
                                                <div class="col form-group">
                                                    <label>Name</label>
                                                    <input type="text" placeholder="Enter name">
                                                </div>
                                                <div class="col form-group">
                                                    <label>Phone number</label>
                                                    <div class="input-group">
                                                        <span>🇮🇳 +91</span>
                                                        <input type="text" placeholder="Enter phone number">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col form-group">
                                                    <label>Email</label>
                                                    <input type="email" placeholder="Enter email">
                                                </div>
                                                <div class="col form-group">
                                                    <label>Select Multiple Educators</label>
                                                    <select multiple>
                                                        <option>Educator 1</option>
                                                        <option>Educator 2</option>
                                                        <option>Educator 3</option>
                                                        <option>Educator 4</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <label class="form-label">Assign tags</label>
                                            <div class="tags">
                                                <span>Active</span>
                                                <span>Trial</span>
                                                <span>Dormant</span>
                                                <span>Lead</span>
                                                <span>+ Add custom tag</span>
                                            </div>

                                            <hr>

                                            <h5>Parent details <span class="search-icon">🔍 Search</span></h5>

                                            <div class="row">
                                                <div class="col form-group">
                                                    <label>Name</label>
                                                    <input type="text" placeholder="Enter name">
                                                </div>
                                                <div class="col form-group">
                                                    <label>Phone number</label>
                                                    <div class="input-group">
                                                        <span>🇮🇳 +91</span>
                                                        <input type="text" placeholder="Enter phone number">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" placeholder="Enter email">
                                            </div>

                                            <hr>

                                            <h5>Additional information</h5>
                                            <div class="form-group">
                                                <label>Admin's note</label>
                                                <textarea rows="4" placeholder="Enter your note here"></textarea>
                                            </div>
                                            <p class="note">This note will be shown to admins on the learner's profile</p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
