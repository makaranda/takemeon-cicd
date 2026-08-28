<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" type="image/jpg" href="{{ url('public/assets/frontend/img/'.$settings['fevicon_logo']) }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="{{ $settings['website_title'] }} | Dashboard" />
    <meta name="author" content="Makaranda Pathirana" />
	  <title>{{ $settings['website_title'] }} | Dashboard</title>
        @include('libraries.app.styles')
        @stack('css')
        <style>
            .sidebar .nav>.nav-item.active>a p, .nav>.nav-item.active>a p {
                font-weight: 200 !important;
            }
            
            
            .logout-btn-item{
                align-content: end;
                background-color: red;
                &:hover{
                  background-color: #8b0000;  
                }
                .logout-btn{
                    color: #fff;
                }
            }
                        
            #loading_response {
                display: inline-block;
                width: 200px;
                height: 200px;
                position: fixed;
                z-index: 99999999;
                text-align: center;
                align-content: space-between;
                /* left: 50%; */
                top: 0%;
                height: 100%;
                background-color: rgba(0,0,0,0.6);
                width: 100%;
            }

            #loading_response:after {
                content: " ";
                display: inline-block;
                width: 180px;
                height: 180px;
                align-items: center;
                position: relative;
                margin: 15% 0;
                border-radius: 50%;
                border: 5px solid #cef;
                border-color: #cef transparent #cef transparent;
                animation: lds-dual-ring 1.2s linear infinite;
            }

            #loading_response .textloading {
                width: 100%;
                position: fixed;
                z-index: 999999999999;
                font-size: 35px;
                text-align: center;
                color: rgb(204 238 255 / 0.6);
                margin-top: 10%;
            }

            @keyframes lds-dual-ring {
              0% {
                transform: rotate(0deg);
              }
              100% {
                transform: rotate(360deg);
              }
            }

            .float-right{
              float: right !important;
            }
            .float-left{
              float: left !important;
            }
            .text-left{
              text-align: left !important;
            }
            .text-right{
              text-align: right !important;
            }
            .text-center{
              text-align: center !important;
            }
        </style>
    </head>
    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
      <span id="loading_response" class="col-12 d-none"><div class="textloading col-12">Processing......</div></span>
      <div class="app-wrapper">
        @include('components.dashboard-nav')
          <main class="app-main">
            <div id="overlay" style="display: block;">
                <div class="loader"></div>
            </div>
            @yield('content')
          </main>
            @include('components.dashboard-footer')
            @include('libraries.app.scripts')
            @stack('scripts')


      </div>
  </body>
</html>
