<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" type="image/jpeg" href="{{ url('public/assets/frontend/img/'.$settings['fevicon_logo']) }}"/>
    <title>{{ $settings['website_title'] }} | Login Form</title>
        @include('libraries.login.styles')
        @stack('css')
        <style>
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
        </style>
    </head>
  <body>
    <span id="loading_response" class="col-12 d-none"><div class="textloading col-12">Processing......</div></span>

        @yield('content')

        @include('libraries.login.scripts')
        @stack('scripts')
  </body>
</html>
