<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ env("APP_NAME") }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet"/>

    <!-- Styles -->
    <style>
        /* ! tailwindcss v3.2.4 | MIT License | https://tailwindcss.com */
        *, ::after, ::before {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
            border-color: #e5e7eb
        }

        ::after, ::before {
            --tw-content: ''
        }

        html {
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            -moz-tab-size: 4;
            tab-size: 4;
            font-family: Figtree, sans-serif;
            font-feature-settings: normal
        }

        body {
            margin: 0;
            line-height: inherit
        }

        hr {
            height: 0;
            color: inherit;
            border-top-width: 1px
        }

        abbr:where([title]) {
            -webkit-text-decoration: underline dotted;
            text-decoration: underline dotted
        }

        h1, h2, h3, h4, h5, h6 {
            font-size: inherit;
            font-weight: inherit
        }

        a {
            color: inherit;
            text-decoration: inherit
        }

        b, strong {
            font-weight: bolder
        }

        code, kbd, pre, samp {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 1em
        }

        small {
            font-size: 80%
        }

        sub, sup {
            font-size: 75%;
            line-height: 0;
            position: relative;
            vertical-align: baseline
        }

        sub {
            bottom: -.25em
        }

        sup {
            top: -.5em
        }

        table {
            text-indent: 0;
            border-color: inherit;
            border-collapse: collapse
        }

        button, input, optgroup, select, textarea {
            font-family: inherit;
            font-size: 100%;
            font-weight: inherit;
            line-height: inherit;
            color: inherit;
            margin: 0;
            padding: 0
        }

        button, select {
            text-transform: none
        }

        [type=button], [type=reset], [type=submit], button {
            -webkit-appearance: button;
            background-color: transparent;
            background-image: none
        }

        :-moz-focusring {
            outline: auto
        }

        :-moz-ui-invalid {
            box-shadow: none
        }

        progress {
            vertical-align: baseline
        }

        ::-webkit-inner-spin-button, ::-webkit-outer-spin-button {
            height: auto
        }

        [type=search] {
            -webkit-appearance: textfield;
            outline-offset: -2px
        }

        ::-webkit-search-decoration {
            -webkit-appearance: none
        }

        ::-webkit-file-upload-button {
            -webkit-appearance: button;
            font: inherit
        }

        summary {
            display: list-item
        }

        blockquote, dd, dl, figure, h1, h2, h3, h4, h5, h6, hr, p, pre {
            margin: 0
        }

        fieldset {
            margin: 0;
            padding: 0
        }

        legend {
            padding: 0
        }

        menu, ol, ul {
            list-style: none;
            margin: 0;
            padding: 0
        }

        textarea {
            resize: vertical
        }

        input::placeholder, textarea::placeholder {
            opacity: 1;
            color: #9ca3af
        }

        [role=button], button {
            cursor: pointer
        }

        :disabled {
            cursor: default
        }

        audio, canvas, embed, iframe, img, object, svg, video {
            display: block;
            vertical-align: middle
        }

        img, video {
            max-width: 100%;
            height: auto
        }

        [hidden] {
            display: none
        }

        *, ::before, ::after {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        ::-webkit-backdrop {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        ::backdrop {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        .relative {
            position: relative
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto
        }

        .mx-6 {
            margin-left: 1.5rem;
            margin-right: 1.5rem
        }

        .ml-4 {
            margin-left: 1rem
        }

        .mt-16 {
            margin-top: 4rem
        }

        .mt-6 {
            margin-top: 1.5rem
        }

        .mt-4 {
            margin-top: 1rem
        }

        .-mt-px {
            margin-top: -1px
        }

        .mr-1 {
            margin-right: 0.25rem
        }

        .flex {
            display: flex
        }

        .inline-flex {
            display: inline-flex
        }

        .grid {
            display: grid
        }

        .h-16 {
            height: 4rem
        }

        .h-7 {
            height: 1.75rem
        }

        .h-6 {
            height: 1.5rem
        }

        .h-5 {
            height: 1.25rem
        }

        .min-h-screen {
            min-height: 100vh
        }

        .w-auto {
            width: auto
        }

        .w-16 {
            width: 4rem
        }

        .w-7 {
            width: 1.75rem
        }

        .w-6 {
            width: 1.5rem
        }

        .w-5 {
            width: 1.25rem
        }

        .max-w-7xl {
            max-width: 80rem
        }

        .shrink-0 {
            flex-shrink: 0
        }

        .scale-100 {
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .grid-cols-1 {
            grid-template-columns:repeat(1, minmax(0, 1fr))
        }

        .items-center {
            align-items: center
        }

        .justify-center {
            justify-content: center
        }

        .gap-6 {
            gap: 1.5rem
        }

        .gap-4 {
            gap: 1rem
        }

        .self-center {
            align-self: center
        }

        .rounded-lg {
            border-radius: 0.5rem
        }

        .rounded-full {
            border-radius: 9999px
        }

        .bg-gray-100 {
            --tw-bg-opacity: 1;
            background-color: rgb(243 244 246 / var(--tw-bg-opacity))
        }

        .bg-white {
            --tw-bg-opacity: 1;
            background-color: rgb(255 255 255 / var(--tw-bg-opacity))
        }

        .bg-red-50 {
            --tw-bg-opacity: 1;
            background-color: rgb(254 242 242 / var(--tw-bg-opacity))
        }

        .bg-dots-darker {
            background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E")
        }

        .from-gray-700\/50 {
            --tw-gradient-from: rgb(55 65 81 / 0.5);
            --tw-gradient-to: rgb(55 65 81 / 0);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .via-transparent {
            --tw-gradient-to: rgb(0 0 0 / 0);
            --tw-gradient-stops: var(--tw-gradient-from), transparent, var(--tw-gradient-to)
        }

        .bg-center {
            background-position: center
        }

        .stroke-red-500 {
            stroke: #ef4444
        }

        .stroke-gray-400 {
            stroke: #9ca3af
        }

        .p-6 {
            padding: 1.5rem
        }

        .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem
        }

        .text-center {
            text-align: center
        }

        .text-right {
            text-align: right
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem
        }

        .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem
        }

        .font-semibold {
            font-weight: 600
        }

        .leading-relaxed {
            line-height: 1.625
        }

        .text-gray-600 {
            --tw-text-opacity: 1;
            color: rgb(75 85 99 / var(--tw-text-opacity))
        }

        .text-gray-900 {
            --tw-text-opacity: 1;
            color: rgb(17 24 39 / var(--tw-text-opacity))
        }

        .text-gray-500 {
            --tw-text-opacity: 1;
            color: rgb(107 114 128 / var(--tw-text-opacity))
        }

        .underline {
            -webkit-text-decoration-line: underline;
            text-decoration-line: underline
        }

        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale
        }

        .shadow-2xl {
            --tw-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            --tw-shadow-colored: 0 25px 50px -12px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .shadow-gray-500\/20 {
            --tw-shadow-color: rgb(107 114 128 / 0.2);
            --tw-shadow: var(--tw-shadow-colored)
        }

        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .selection\:bg-red-500 *::selection {
            --tw-bg-opacity: 1;
            background-color: rgb(239 68 68 / var(--tw-bg-opacity))
        }

        .selection\:text-white *::selection {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .selection\:bg-red-500::selection {
            --tw-bg-opacity: 1;
            background-color: rgb(239 68 68 / var(--tw-bg-opacity))
        }

        .selection\:text-white::selection {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .hover\:text-gray-900:hover {
            --tw-text-opacity: 1;
            color: rgb(17 24 39 / var(--tw-text-opacity))
        }

        .hover\:text-gray-700:hover {
            --tw-text-opacity: 1;
            color: rgb(55 65 81 / var(--tw-text-opacity))
        }

        .focus\:rounded-sm:focus {
            border-radius: 0.125rem
        }

        .focus\:outline:focus {
            outline-style: solid
        }

        .focus\:outline-2:focus {
            outline-width: 2px
        }

        .focus\:outline-red-500:focus {
            outline-color: #ef4444
        }

        .group:hover .group-hover\:stroke-gray-600 {
            stroke: #4b5563
        }

        .z-10 {
            z-index: 10
        }

        @media (prefers-reduced-motion: no-preference) {
            .motion-safe\:hover\:scale-\[1\.01\]:hover {
                --tw-scale-x: 1.01;
                --tw-scale-y: 1.01;
                transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
            }
        }

        @media (prefers-color-scheme: dark) {
            .dark\:bg-gray-900 {
                --tw-bg-opacity: 1;
                background-color: rgb(17 24 39 / var(--tw-bg-opacity))
            }

            .dark\:bg-gray-800\/50 {
                background-color: rgb(31 41 55 / 0.5)
            }

            .dark\:bg-red-800\/20 {
                background-color: rgb(153 27 27 / 0.2)
            }

            .dark\:bg-dots-lighter {
                background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E")
            }

            .dark\:bg-gradient-to-bl {
                background-image: linear-gradient(to bottom left, var(--tw-gradient-stops))
            }

            .dark\:stroke-gray-600 {
                stroke: #4b5563
            }

            .dark\:text-gray-400 {
                --tw-text-opacity: 1;
                color: rgb(156 163 175 / var(--tw-text-opacity))
            }

            .dark\:text-white {
                --tw-text-opacity: 1;
                color: rgb(255 255 255 / var(--tw-text-opacity))
            }

            .dark\:shadow-none {
                --tw-shadow: 0 0 #0000;
                --tw-shadow-colored: 0 0 #0000;
                box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
            }

            .dark\:ring-1 {
                --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
                --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);
                box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
            }

            .dark\:ring-inset {
                --tw-ring-inset: inset
            }

            .dark\:ring-white\/5 {
                --tw-ring-color: rgb(255 255 255 / 0.05)
            }

            .dark\:hover\:text-white:hover {
                --tw-text-opacity: 1;
                color: rgb(255 255 255 / var(--tw-text-opacity))
            }

            .group:hover .dark\:group-hover\:stroke-gray-400 {
                stroke: #9ca3af
            }
        }

        @media (min-width: 640px) {
            .sm\:fixed {
                position: fixed
            }

            .sm\:top-0 {
                top: 0px
            }

            .sm\:right-0 {
                right: 0px
            }

            .sm\:ml-0 {
                margin-left: 0px
            }

            .sm\:flex {
                display: flex
            }

            .sm\:items-center {
                align-items: center
            }

            .sm\:justify-center {
                justify-content: center
            }

            .sm\:justify-between {
                justify-content: space-between
            }

            .sm\:text-left {
                text-align: left
            }

            .sm\:text-right {
                text-align: right
            }
        }

        @media (min-width: 768px) {
            .md\:grid-cols-2 {
                grid-template-columns:repeat(2, minmax(0, 1fr))
            }
        }

        @media (min-width: 1024px) {
            .lg\:gap-8 {
                gap: 2rem
            }

            .lg\:p-8 {
                padding: 2rem
            }
        }
    </style>
</head>
<body class="antialiased">
<div
    class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">

    <div class="max-w-7xl mx-auto p-6 lg:p-8">
        <div class="flex justify-center">
            <svg width="146" height="69" viewBox="0 0 146 69" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_1_5)">
                    <g clip-path="url(#clip1_1_5)">
                        <path d="M30 0.198631H29V1.19863H30V0.198631Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M31 0.205479H30V1.20548H31V0.205479Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M32 0.21233H31V1.21233H32V0.21233Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M33 0.219177H32V1.21918H33V0.219177Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M34 0.226028H33V1.22603H34V0.226028Z" fill="#3F1F78"/>
                        <path d="M35 0.232876H34V1.23288H35V0.232876Z" fill="#3F1F78"/>
                        <path d="M36 0.239727H35V1.23973H36V0.239727Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M37 0.246574H36V1.24657H37V0.246574Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M38 0.253426H37V1.25343H38V0.253426Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M39 0.260273H38V1.26027H39V0.260273Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M29 1.19178H28V2.19178H29V1.19178Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M30 1.19863H29V2.19863H30V1.19863Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M31 1.20548H30V2.20548H31V1.20548Z" fill="#3F1F78"/>
                        <path d="M32 1.21233H31V2.21233H32V1.21233Z" fill="#3F1F78"/>
                        <path d="M33 1.21918H32V2.21918H33V1.21918Z" fill="#3F1F78"/>
                        <path d="M34 1.22603H33V2.22603H34V1.22603Z" fill="#3F1F78"/>
                        <path d="M35 1.23288H34V2.23288H35V1.23288Z" fill="#3F1F78"/>
                        <path d="M36 1.23973H35V2.23973H36V1.23973Z" fill="#3F1F78"/>
                        <path d="M37 1.24657H36V2.24657H37V1.24657Z" fill="#3F1F78"/>
                        <path d="M38 1.25343H37V2.25343H38V1.25343Z" fill="#3F1F78"/>
                        <path d="M39 1.26027H38V2.26027H39V1.26027Z" fill="#3F1F78"/>
                        <path d="M40 1.26712H39V2.26712H40V1.26712Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M41 1.27397H40V2.27397H41V1.27397Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M26 2.17123H25V3.17123H26V2.17123Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M27 2.17808H26V3.17808H27V2.17808Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M28 2.18493H27V3.18493H28V2.18493Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M29 2.19178H28V3.19178H29V2.19178Z" fill="#3F1F78"/>
                        <path d="M30 2.19863H29V3.19863H30V2.19863Z" fill="#3F1F78"/>
                        <path d="M31 2.20548H30V3.20548H31V2.20548Z" fill="#3F1F78"/>
                        <path d="M32 2.21233H31V3.21233H32V2.21233Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M33 2.21918H32V3.21918H33V2.21918Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M34 2.22603H33V3.22603H34V2.22603Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M35 2.23288H34V3.23288H35V2.23288Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M36 2.23973H35V3.23973H36V2.23973Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M37 2.24657H36V3.24657H37V2.24657Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M38 2.25343H37V3.25343H38V2.25343Z" fill="#3F1F78"/>
                        <path d="M39 2.26027H38V3.26027H39V2.26027Z" fill="#3F1F78"/>
                        <path d="M40 2.26712H39V3.26712H40V2.26712Z" fill="#3F1F78"/>
                        <path d="M41 2.27397H40V3.27397H41V2.27397Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M42 2.28082H41V3.28082H42V2.28082Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M43 2.28767H42V3.28767H43V2.28767Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M44 2.29452H43V3.29452H44V2.29452Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M23 3.15068H22V4.15068H23V3.15068Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M24 3.15753H23V4.15753H24V3.15753Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M25 3.16438H24V4.16438H25V3.16438Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M26 3.17123H25V4.17123H26V3.17123Z" fill="#3F1F78"/>
                        <path d="M27 3.17808H26V4.17808H27V3.17808Z" fill="#3F1F78"/>
                        <path d="M28 3.18493H27V4.18493H28V3.18493Z" fill="#3F1F78"/>
                        <path d="M29 3.19178H28V4.19178H29V3.19178Z" fill="#3F1F78"/>
                        <path d="M30 3.19863H29V4.19863H30V3.19863Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M31 3.20548H30V4.20548H31V3.20548Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M38 3.25343H37V4.25343H38V3.25343Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M39 3.26027H38V4.26027H39V3.26027Z" fill="#401E78" fill-opacity="0.623529"/>
                        <path d="M40 3.26712H39V4.26712H40V3.26712Z" fill="#3F1F78"/>
                        <path d="M41 3.27397H40V4.27397H41V3.27397Z" fill="#3F1F78"/>
                        <path d="M42 3.28082H41V4.28082H42V3.28082Z" fill="#3F1F78"/>
                        <path d="M43 3.28767H42V4.28767H43V3.28767Z" fill="#3F1F78"/>
                        <path d="M44 3.29452H43V4.29452H44V3.29452Z" fill="#3F1F78"/>
                        <path d="M45 3.30137H44V4.30137H45V3.30137Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M46 3.30822H45V4.30822H46V3.30822Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M21 4.13699H20V5.13699H21V4.13699Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M22 4.14384H21V5.14384H22V4.14384Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M23 4.15068H22V5.15068H23V4.15068Z" fill="#3F1F78"/>
                        <path d="M24 4.15753H23V5.15753H24V4.15753Z" fill="#3F1F78"/>
                        <path d="M25 4.16438H24V5.16438H25V4.16438Z" fill="#3F1F78"/>
                        <path d="M26 4.17123H25V5.17123H26V4.17123Z" fill="#3F1F78"/>
                        <path d="M27 4.17808H26V5.17808H27V4.17808Z" fill="#3F1F78"/>
                        <path d="M28 4.18493H27V5.18493H28V4.18493Z" fill="#3F1F78"/>
                        <path d="M29 4.19178H28V5.19178H29V4.19178Z" fill="#3E1E77" fill-opacity="0.560784"/>
                        <path d="M40 4.26712H39V5.26712H40V4.26712Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M41 4.27397H40V5.27397H41V4.27397Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M42 4.28082H41V5.28082H42V4.28082Z" fill="#3F1F78"/>
                        <path d="M43 4.28767H42V5.28767H43V4.28767Z" fill="#3F1F78"/>
                        <path d="M44 4.29452H43V5.29452H44V4.29452Z" fill="#3F1F78"/>
                        <path d="M45 4.30137H44V5.30137H45V4.30137Z" fill="#3F1F78"/>
                        <path d="M46 4.30822H45V5.30822H46V4.30822Z" fill="#3F1F78"/>
                        <path d="M47 4.31507H46V5.31507H47V4.31507Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M48 4.32192H47V5.32192H48V4.32192Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M20 5.13014H19V6.13014H20V5.13014Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M21 5.13699H20V6.13699H21V5.13699Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M22 5.14384H21V6.14384H22V5.14384Z" fill="#3F1F78"/>
                        <path d="M23 5.15068H22V6.15068H23V5.15068Z" fill="#3F1F78"/>
                        <path d="M24 5.15753H23V6.15753H24V5.15753Z" fill="#3F1F78"/>
                        <path d="M25 5.16438H24V6.16438H25V5.16438Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M26 5.17123H25V6.17123H26V5.17123Z" fill="#3F1F78"/>
                        <path d="M27 5.17808H26V6.17808H27V5.17808Z" fill="#3F1F78"/>
                        <path d="M28 5.18493H27V6.18493H28V5.18493Z" fill="#3E1E77" fill-opacity="0.560784"/>
                        <path d="M41 5.27397H40V6.27397H41V5.27397Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M42 5.28082H41V6.28082H42V5.28082Z" fill="#3F1F78"/>
                        <path d="M43 5.28767H42V6.28767H43V5.28767Z" fill="#3F1F78"/>
                        <path d="M44 5.29452H43V6.29452H44V5.29452Z" fill="#3F1F78"/>
                        <path d="M45 5.30137H44V6.30137H45V5.30137Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M46 5.30822H45V6.30822H46V5.30822Z" fill="#3F1F78"/>
                        <path d="M47 5.31507H46V6.31507H47V5.31507Z" fill="#3F1F78"/>
                        <path d="M48 5.32192H47V6.32192H48V5.32192Z" fill="#3F1F78"/>
                        <path d="M49 5.32877H48V6.32877H49V5.32877Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M50 5.33562H49V6.33562H50V5.33562Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M18 6.11644H17V7.11644H18V6.11644Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M19 6.12329H18V7.12329H19V6.12329Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M20 6.13014H19V7.13014H20V6.13014Z" fill="#3F1F78"/>
                        <path d="M21 6.13699H20V7.13699H21V6.13699Z" fill="#3F1F78"/>
                        <path d="M22 6.14384H21V7.14384H22V6.14384Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M23 6.15068H22V7.15068H23V6.15068Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M24 6.15753H23V7.15753H24V6.15753Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M25 6.16438H24V7.16438H25V6.16438Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M26 6.17123H25V7.17123H26V6.17123Z" fill="#3F1F78"/>
                        <path d="M27 6.17808H26V7.17808H27V6.17808Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M28 6.18493H27V7.18493H28V6.18493Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M42 6.28082H41V7.28082H42V6.28082Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M43 6.28767H42V7.28767H43V6.28767Z" fill="#3F1F78"/>
                        <path d="M44 6.29452H43V7.29452H44V6.29452Z" fill="#3F1F78"/>
                        <path d="M45 6.30137H44V7.30137H45V6.30137Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M46 6.30822H45V7.30822H46V6.30822Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M47 6.31507H46V7.31507H47V6.31507Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M48 6.32192H47V7.32192H48V6.32192Z" fill="#3F1F78"/>
                        <path d="M49 6.32877H48V7.32877H49V6.32877Z" fill="#3F1F78"/>
                        <path d="M50 6.33562H49V7.33562H50V6.33562Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M51 6.34247H50V7.34247H51V6.34247Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M17 7.10959H16V8.10959H17V7.10959Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M18 7.11644H17V8.11644H18V7.11644Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M19 7.12329H18V8.12329H19V7.12329Z" fill="#3F1F78"/>
                        <path d="M20 7.13014H19V8.13014H20V7.13014Z" fill="#3F1F78"/>
                        <path d="M21 7.13699H20V8.13699H21V7.13699Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M22 7.14384H21V8.14384H22V7.14384Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M24 7.15753H23V8.15753H24V7.15753Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M25 7.16438H24V8.16438H25V7.16438Z" fill="#3F1F78"/>
                        <path d="M26 7.17123H25V8.17123H26V7.17123Z" fill="#3F1F78"/>
                        <path d="M27 7.17808H26V8.17808H27V7.17808Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M42 7.28082H41V8.28082H42V7.28082Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M43 7.28767H42V8.28767H43V7.28767Z" fill="#3F1F78"/>
                        <path d="M44 7.29452H43V8.29452H44V7.29452Z" fill="#3F1F78"/>
                        <path d="M45 7.30137H44V8.30137H45V7.30137Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M48 7.32192H47V8.32192H48V7.32192Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M49 7.32877H48V8.32877H49V7.32877Z" fill="#3F1F78"/>
                        <path d="M50 7.33562H49V8.33562H50V7.33562Z" fill="#3F1F78"/>
                        <path d="M51 7.34247H50V8.34247H51V7.34247Z" fill="#3F1F78"/>
                        <path d="M52 7.34932H51V8.34932H52V7.34932Z" fill="#3E2079" fill-opacity="0.372549"/>
                        <path d="M16 8.10274H15V9.10274H16V8.10274Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M17 8.10959H16V9.10959H17V8.10959Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M18 8.11644H17V9.11644H18V8.11644Z" fill="#3F1F78"/>
                        <path d="M19 8.12329H18V9.12329H19V8.12329Z" fill="#3F1F78"/>
                        <path d="M20 8.13014H19V9.13014H20V8.13014Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M24 8.15754H23V9.15754H24V8.15754Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M25 8.16438H24V9.16438H25V8.16438Z" fill="#3F1F78"/>
                        <path d="M26 8.17123H25V9.17123H26V8.17123Z" fill="#3F1F78"/>
                        <path d="M27 8.17808H26V9.17808H27V8.17808Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M43 8.28767H42V9.28767H43V8.28767Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M44 8.29452H43V9.29452H44V8.29452Z" fill="#3F1F78"/>
                        <path d="M45 8.30137H44V9.30137H45V8.30137Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M49 8.32877H48V9.32877H49V8.32877Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M50 8.33562H49V9.33562H50V8.33562Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M51 8.34246H50V9.34246H51V8.34246Z" fill="#3F1F78"/>
                        <path d="M52 8.34932H51V9.34932H52V8.34932Z" fill="#3F1F78"/>
                        <path d="M53 8.35616H52V9.35616H53V8.35616Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M16 9.10274H15V10.1027H16V9.10274Z" fill="#402078" fill-opacity="0.564706"/>
                        <path d="M17 9.10959H16V10.1096H17V9.10959Z" fill="#3F1F78"/>
                        <path d="M18 9.11644H17V10.1164H18V9.11644Z" fill="#3F1F78"/>
                        <path d="M19 9.12329H18V10.1233H19V9.12329Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M24 9.15754H23V10.1575H24V9.15754Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M25 9.16438H24V10.1644H25V9.16438Z" fill="#3F1F78"/>
                        <path d="M26 9.17123H25V10.1712H26V9.17123Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M43 9.28767H42V10.2877H43V9.28767Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M44 9.29452H43V10.2945H44V9.29452Z" fill="#3F1F78"/>
                        <path d="M45 9.30137H44V10.3014H45V9.30137Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M50 9.33562H49V10.3356H50V9.33562Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M51 9.34246H50V10.3425H51V9.34246Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M52 9.34932H51V10.3493H52V9.34932Z" fill="#3F1F78"/>
                        <path d="M53 9.35616H52V10.3562H53V9.35616Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M54 9.36301H53V10.363H54V9.36301Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M15 10.0959H14V11.0959H15V10.0959Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M16 10.1027H15V11.1027H16V10.1027Z" fill="#3F1F78"/>
                        <path d="M17 10.1096H16V11.1096H17V10.1096Z" fill="#3F1F78"/>
                        <path d="M18 10.1164H17V11.1164H18V10.1164Z" fill="#3E1E77" fill-opacity="0.560784"/>
                        <path d="M24 10.1575H23V11.1575H24V10.1575Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M25 10.1644H24V11.1644H25V10.1644Z" fill="#3F1F78"/>
                        <path d="M26 10.1712H25V11.1712H26V10.1712Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M43 10.2877H42V11.2877H43V10.2877Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M44 10.2945H43V11.2945H44V10.2945Z" fill="#3F1F78"/>
                        <path d="M45 10.3014H44V11.3014H45V10.3014Z" fill="#3F1F78"/>
                        <path d="M46 10.3082H45V11.3082H46V10.3082Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M51 10.3425H50V11.3425H51V10.3425Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M52 10.3493H51V11.3493H52V10.3493Z" fill="#3F1F78"/>
                        <path d="M53 10.3562H52V11.3562H53V10.3562Z" fill="#3F1F78"/>
                        <path d="M54 10.363H53V11.363H54V10.363Z" fill="#3E2077" fill-opacity="0.560784"/>
                        <path d="M15 11.0959H14V12.0959H15V11.0959Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M16 11.1027H15V12.1027H16V11.1027Z" fill="#3F1F78"/>
                        <path d="M17 11.1096H16V12.1096H17V11.1096Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M18 11.1164H17V12.1164H18V11.1164Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M24 11.1575H23V12.1575H24V11.1575Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M25 11.1644H24V12.1644H25V11.1644Z" fill="#3F1F78"/>
                        <path d="M26 11.1712H25V12.1712H26V11.1712Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M43 11.2877H42V12.2877H43V11.2877Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M44 11.2945H43V12.2945H44V11.2945Z" fill="#3F1F78"/>
                        <path d="M45 11.3014H44V12.3014H45V11.3014Z" fill="#3F1F78"/>
                        <path d="M46 11.3082H45V12.3082H46V11.3082Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M52 11.3493H51V12.3493H52V11.3493Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M53 11.3562H52V12.3562H53V11.3562Z" fill="#3F1F78"/>
                        <path d="M54 11.363H53V12.363H54V11.363Z" fill="#3F1F78"/>
                        <path d="M55 11.3699H54V12.3699H55V11.3699Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M14 12.089H13V13.089H14V12.089Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M15 12.0959H14V13.0959H15V12.0959Z" fill="#3F1F78"/>
                        <path d="M16 12.1027H15V13.1027H16V12.1027Z" fill="#3F1F78"/>
                        <path d="M17 12.1096H16V13.1096H17V12.1096Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M24 12.1575H23V13.1575H24V12.1575Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M25 12.1644H24V13.1644H25V12.1644Z" fill="#3F1F78"/>
                        <path d="M26 12.1712H25V13.1712H26V12.1712Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M43 12.2877H42V13.2877H43V12.2877Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M44 12.2945H43V13.2945H44V12.2945Z" fill="#3F1F78"/>
                        <path d="M45 12.3014H44V13.3014H45V12.3014Z" fill="#3F1F78"/>
                        <path d="M46 12.3082H45V13.3082H46V12.3082Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M52 12.3493H51V13.3493H52V12.3493Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M53 12.3562H52V13.3562H53V12.3562Z" fill="#3F1F78"/>
                        <path d="M54 12.363H53V13.363H54V12.363Z" fill="#3F1F78"/>
                        <path d="M55 12.3699H54V13.3699H55V12.3699Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M14 13.089H13V14.089H14V13.089Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M15 13.0959H14V14.0959H15V13.0959Z" fill="#3F1F78"/>
                        <path d="M16 13.1027H15V14.1027H16V13.1027Z" fill="#3F1F78"/>
                        <path d="M17 13.1096H16V14.1096H17V13.1096Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M24 13.1575H23V14.1575H24V13.1575Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M25 13.1644H24V14.1644H25V13.1644Z" fill="#3F1F78"/>
                        <path d="M26 13.1712H25V14.1712H26V13.1712Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M43 13.2877H42V14.2877H43V13.2877Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M44 13.2945H43V14.2945H44V13.2945Z" fill="#3F1F78"/>
                        <path d="M45 13.3014H44V14.3014H45V13.3014Z" fill="#3F1F78"/>
                        <path d="M46 13.3082H45V14.3082H46V13.3082Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M53 13.3562H52V14.3562H53V13.3562Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M54 13.363H53V14.363H54V13.363Z" fill="#3F1F78"/>
                        <path d="M55 13.3699H54V14.3699H55V13.3699Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M14 14.089H13V15.089H14V14.089Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M15 14.0959H14V15.0959H15V14.0959Z" fill="#3F1F78"/>
                        <path d="M16 14.1027H15V15.1027H16V14.1027Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M24 14.1575H23V15.1575H24V14.1575Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M25 14.1644H24V15.1644H25V14.1644Z" fill="#3F1F78"/>
                        <path d="M26 14.1712H25V15.1712H26V14.1712Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M43 14.2877H42V15.2877H43V14.2877Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M44 14.2945H43V15.2945H44V14.2945Z" fill="#3F1F78"/>
                        <path d="M45 14.3014H44V15.3014H45V14.3014Z" fill="#3F1F78"/>
                        <path d="M46 14.3082H45V15.3082H46V14.3082Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M53 14.3562H52V15.3562H53V14.3562Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M54 14.363H53V15.363H54V14.363Z" fill="#3F1F78"/>
                        <path d="M55 14.3699H54V15.3699H55V14.3699Z" fill="#3F1F78"/>
                        <path d="M56 14.3767H55V15.3767H56V14.3767Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M14 15.089H13V16.089H14V15.089Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M15 15.0959H14V16.0959H15V15.0959Z" fill="#3F1F78"/>
                        <path d="M16 15.1027H15V16.1027H16V15.1027Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M24 15.1575H23V16.1575H24V15.1575Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M25 15.1644H24V16.1644H25V15.1644Z" fill="#3F1F78"/>
                        <path d="M26 15.1712H25V16.1712H26V15.1712Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M43 15.2877H42V16.2877H43V15.2877Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M44 15.2945H43V16.2945H44V15.2945Z" fill="#3F1F78"/>
                        <path d="M45 15.3014H44V16.3014H45V15.3014Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M53 15.3562H52V16.3562H53V15.3562Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M54 15.363H53V16.363H54V15.363Z" fill="#3F1F78"/>
                        <path d="M55 15.3699H54V16.3699H55V15.3699Z" fill="#3F1F78"/>
                        <path d="M56 15.3767H55V16.3767H56V15.3767Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M14 16.089H13V17.089H14V16.089Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M15 16.0959H14V17.0959H15V16.0959Z" fill="#3F1F78"/>
                        <path d="M16 16.1027H15V17.1027H16V16.1027Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M24 16.1575H23V17.1575H24V16.1575Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M25 16.1644H24V17.1644H25V16.1644Z" fill="#3F1F78"/>
                        <path d="M26 16.1712H25V17.1712H26V16.1712Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M43 16.2877H42V17.2877H43V16.2877Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M44 16.2945H43V17.2945H44V16.2945Z" fill="#3F1F78"/>
                        <path d="M45 16.3014H44V17.3014H45V16.3014Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M53 16.3562H52V17.3562H53V16.3562Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M54 16.363H53V17.363H54V16.363Z" fill="#3F1F78"/>
                        <path d="M55 16.3699H54V17.3699H55V16.3699Z" fill="#3F1F78"/>
                        <path d="M56 16.3767H55V17.3767H56V16.3767Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M14 17.089H13V18.089H14V17.089Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M15 17.0959H14V18.0959H15V17.0959Z" fill="#3F1F78"/>
                        <path d="M16 17.1027H15V18.1027H16V17.1027Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M24 17.1575H23V18.1575H24V17.1575Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M25 17.1644H24V18.1644H25V17.1644Z" fill="#3F1F78"/>
                        <path d="M26 17.1712H25V18.1712H26V17.1712Z" fill="#3F1F78"/>
                        <path d="M27 17.1781H26V18.1781H27V17.1781Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M33 17.2192H32V18.2192H33V17.2192Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M34 17.226H33V18.226H34V17.226Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M35 17.2329H34V18.2329H35V17.2329Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M36 17.2397H35V18.2397H36V17.2397Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M43 17.2877H42V18.2877H43V17.2877Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M44 17.2945H43V18.2945H44V17.2945Z" fill="#3F1F78"/>
                        <path d="M45 17.3014H44V18.3014H45V17.3014Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M53 17.3562H52V18.3562H53V17.3562Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M54 17.363H53V18.363H54V17.363Z" fill="#3F1F78"/>
                        <path d="M55 17.3699H54V18.3699H55V17.3699Z" fill="#3F1F78"/>
                        <path d="M56 17.3767H55V18.3767H56V17.3767Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M87 17.589H86V18.589H87V17.589Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M88 17.5959H87V18.5959H88V17.5959Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M89 17.6027H88V18.6027H89V17.6027Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M90 17.6096H89V18.6096H90V17.6096Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M91 17.6164H90V18.6164H91V17.6164Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M14 18.089H13V19.089H14V18.089Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M15 18.0959H14V19.0959H15V18.0959Z" fill="#3F1F78"/>
                        <path d="M16 18.1027H15V19.1027H16V18.1027Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M24 18.1575H23V19.1575H24V18.1575Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M25 18.1644H24V19.1644H25V18.1644Z" fill="#3F1F78"/>
                        <path d="M26 18.1712H25V19.1712H26V18.1712Z" fill="#3F1F78"/>
                        <path d="M27 18.1781H26V19.1781H27V18.1781Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M31 18.2055H30V19.2055H31V18.2055Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M32 18.2123H31V19.2123H32V18.2123Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M33 18.2192H32V19.2192H33V18.2192Z" fill="#3F1F78"/>
                        <path d="M34 18.226H33V19.226H34V18.226Z" fill="#3F1F78"/>
                        <path d="M35 18.2329H34V19.2329H35V18.2329Z" fill="#3F1F78"/>
                        <path d="M36 18.2397H35V19.2397H36V18.2397Z" fill="#3F1F78"/>
                        <path d="M37 18.2466H36V19.2466H37V18.2466Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M38 18.2534H37V19.2534H38V18.2534Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M43 18.2877H42V19.2877H43V18.2877Z" fill="#3F1F78"/>
                        <path d="M44 18.2945H43V19.2945H44V18.2945Z" fill="#3F1F78"/>
                        <path d="M45 18.3014H44V19.3014H45V18.3014Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M53 18.3562H52V19.3562H53V18.3562Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M54 18.363H53V19.363H54V18.363Z" fill="#3F1F78"/>
                        <path d="M55 18.3699H54V19.3699H55V18.3699Z" fill="#3F1F78"/>
                        <path d="M56 18.3767H55V19.3767H56V18.3767Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M84 18.5685H83V19.5685H84V18.5685Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M85 18.5753H84V19.5753H85V18.5753Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M86 18.5822H85V19.5822H86V18.5822Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M87 18.589H86V19.589H87V18.589Z" fill="#3F1F78"/>
                        <path d="M88 18.5959H87V19.5959H88V18.5959Z" fill="#3F1F78"/>
                        <path d="M89 18.6027H88V19.6027H89V18.6027Z" fill="#3F1F78"/>
                        <path d="M90 18.6096H89V19.6096H90V18.6096Z" fill="#3F1F78"/>
                        <path d="M91 18.6164H90V19.6164H91V18.6164Z" fill="#3F1F78"/>
                        <path d="M92 18.6233H91V19.6233H92V18.6233Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M14 19.089H13V20.089H14V19.089Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M15 19.0959H14V20.0959H15V19.0959Z" fill="#3F1F78"/>
                        <path d="M16 19.1027H15V20.1027H16V19.1027Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M25 19.1644H24V20.1644H25V19.1644Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M26 19.1712H25V20.1712H26V19.1712Z" fill="#3F1F78"/>
                        <path d="M27 19.1781H26V20.1781H27V19.1781Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M30 19.1986H29V20.1986H30V19.1986Z" fill="#402078" fill-opacity="0.564706"/>
                        <path d="M31 19.2055H30V20.2055H31V19.2055Z" fill="#3F1F78"/>
                        <path d="M32 19.2123H31V20.2123H32V19.2123Z" fill="#3F1F78"/>
                        <path d="M33 19.2192H32V20.2192H33V19.2192Z" fill="#3F1F78"/>
                        <path d="M34 19.226H33V20.226H34V19.226Z" fill="#3F1F78"/>
                        <path d="M35 19.2329H34V20.2329H35V19.2329Z" fill="#3F1F78"/>
                        <path d="M36 19.2397H35V20.2397H36V19.2397Z" fill="#3F1F78"/>
                        <path d="M37 19.2466H36V20.2466H37V19.2466Z" fill="#3F1F78"/>
                        <path d="M38 19.2534H37V20.2534H38V19.2534Z" fill="#3F1F78"/>
                        <path d="M39 19.2603H38V20.2603H39V19.2603Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M40 19.2671H39V20.2671H40V19.2671Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M42 19.2808H41V20.2808H42V19.2808Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M43 19.2877H42V20.2877H43V19.2877Z" fill="#3F1F78"/>
                        <path d="M44 19.2945H43V20.2945H44V19.2945Z" fill="#3F1F78"/>
                        <path d="M45 19.3014H44V20.3014H45V19.3014Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M53 19.3562H52V20.3562H53V19.3562Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M54 19.363H53V20.363H54V19.363Z" fill="#3F1F78"/>
                        <path d="M55 19.3699H54V20.3699H55V19.3699Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M75 19.5068H74V20.5068H75V19.5068Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M76 19.5137H75V20.5137H76V19.5137Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M77 19.5205H76V20.5205H77V19.5205Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M78 19.5274H77V20.5274H78V19.5274Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M79 19.5342H78V20.5342H79V19.5342Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M80 19.5411H79V20.5411H80V19.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 19.5479H80V20.5479H81V19.5479Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M83 19.5616H82V20.5616H83V19.5616Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M84 19.5685H83V20.5685H84V19.5685Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M85 19.5753H84V20.5753H85V19.5753Z" fill="#3F1F78"/>
                        <path d="M86 19.5822H85V20.5822H86V19.5822Z" fill="#3F1F78"/>
                        <path d="M87 19.589H86V20.589H87V19.589Z" fill="#3F1F78"/>
                        <path d="M88 19.5959H87V20.5959H88V19.5959Z" fill="#3F1F78"/>
                        <path d="M89 19.6027H88V20.6027H89V19.6027Z" fill="#3F1F78"/>
                        <path d="M90 19.6096H89V20.6096H90V19.6096Z" fill="#3F1F78"/>
                        <path d="M91 19.6164H90V20.6164H91V19.6164Z" fill="#3F1F78"/>
                        <path d="M92 19.6233H91V20.6233H92V19.6233Z" fill="#3F1F78"/>
                        <path d="M93 19.6301H92V20.6301H93V19.6301Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M14 20.089H13V21.089H14V20.089Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M15 20.0959H14V21.0959H15V20.0959Z" fill="#3F1F78"/>
                        <path d="M16 20.1027H15V21.1027H16V20.1027Z" fill="#3F1F78"/>
                        <path d="M17 20.1096H16V21.1096H17V20.1096Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M25 20.1644H24V21.1644H25V20.1644Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M26 20.1712H25V21.1712H26V20.1712Z" fill="#3F1F78"/>
                        <path d="M27 20.1781H26V21.1781H27V20.1781Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M29 20.1918H28V21.1918H29V20.1918Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M30 20.1986H29V21.1986H30V20.1986Z" fill="#3F1F78"/>
                        <path d="M31 20.2055H30V21.2055H31V20.2055Z" fill="#3F1F78"/>
                        <path d="M32 20.2123H31V21.2123H32V20.2123Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M33 20.2192H32V21.2192H33V20.2192Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M34 20.226H33V21.226H34V20.226Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M35 20.2329H34V21.2329H35V20.2329Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M36 20.2397H35V21.2397H36V20.2397Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M37 20.2466H36V21.2466H37V20.2466Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M38 20.2534H37V21.2534H38V20.2534Z" fill="#3F1F78"/>
                        <path d="M39 20.2603H38V21.2603H39V20.2603Z" fill="#3F1F78"/>
                        <path d="M40 20.2671H39V21.2671H40V20.2671Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M41 20.274H40V21.274H41V20.274Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M42 20.2808H41V21.2808H42V20.2808Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M43 20.2877H42V21.2877H43V20.2877Z" fill="#3F1F78"/>
                        <path d="M44 20.2945H43V21.2945H44V20.2945Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M53 20.3562H52V21.3562H53V20.3562Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M54 20.363H53V21.363H54V20.363Z" fill="#3F1F78"/>
                        <path d="M55 20.3699H54V21.3699H55V20.3699Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M72 20.4863H71V21.4863H72V20.4863Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M73 20.4932H72V21.4932H73V20.4932Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M74 20.5H73V21.5H74V20.5Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M75 20.5068H74V21.5068H75V20.5068Z" fill="#3F1F78"/>
                        <path d="M76 20.5137H75V21.5137H76V20.5137Z" fill="#3F1F78"/>
                        <path d="M77 20.5205H76V21.5205H77V20.5205Z" fill="#3F1F78"/>
                        <path d="M78 20.5274H77V21.5274H78V20.5274Z" fill="#3F1F78"/>
                        <path d="M79 20.5342H78V21.5342H79V20.5342Z" fill="#3F1F78"/>
                        <path d="M80 20.5411H79V21.5411H80V20.5411Z" fill="#3F1F78"/>
                        <path d="M81 20.5479H80V21.5479H81V20.5479Z" fill="#3F1F78"/>
                        <path d="M82 20.5548H81V21.5548H82V20.5548Z" fill="#3F1F78"/>
                        <path d="M83 20.5616H82V21.5616H83V20.5616Z" fill="#3F1F78"/>
                        <path d="M84 20.5685H83V21.5685H84V20.5685Z" fill="#3F1F78"/>
                        <path d="M85 20.5753H84V21.5753H85V20.5753Z" fill="#3F1F78"/>
                        <path d="M86 20.5822H85V21.5822H86V20.5822Z" fill="#3F1F78"/>
                        <path d="M87 20.589H86V21.589H87V20.589Z" fill="#3F1F78"/>
                        <path d="M88 20.5959H87V21.5959H88V20.5959Z" fill="#3F1F78"/>
                        <path d="M89 20.6027H88V21.6027H89V20.6027Z" fill="#3F1F78"/>
                        <path d="M90 20.6096H89V21.6096H90V20.6096Z" fill="#3F1F78"/>
                        <path d="M91 20.6164H90V21.6164H91V20.6164Z" fill="#3F1F78"/>
                        <path d="M92 20.6233H91V21.6233H92V20.6233Z" fill="#3F1F78"/>
                        <path d="M93 20.6301H92V21.6301H93V20.6301Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M14 21.089H13V22.089H14V21.089Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M15 21.0959H14V22.0959H15V21.0959Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M16 21.1027H15V22.1027H16V21.1027Z" fill="#3F1F78"/>
                        <path d="M17 21.1096H16V22.1096H17V21.1096Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M25 21.1644H24V22.1644H25V21.1644Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M26 21.1712H25V22.1712H26V21.1712Z" fill="#3F1F78"/>
                        <path d="M27 21.1781H26V22.1781H27V21.1781Z" fill="#3F1F78"/>
                        <path d="M28 21.1849H27V22.1849H28V21.1849Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M29 21.1918H28V22.1918H29V21.1918Z" fill="#3F1F78"/>
                        <path d="M30 21.1986H29V22.1986H30V21.1986Z" fill="#3F1F78"/>
                        <path d="M31 21.2055H30V22.2055H31V21.2055Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M32 21.2123H31V22.2123H32V21.2123Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M38 21.2534H37V22.2534H38V21.2534Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M39 21.2603H38V22.2603H39V21.2603Z" fill="#3F1F78"/>
                        <path d="M40 21.2671H39V22.2671H40V21.2671Z" fill="#3F1F78"/>
                        <path d="M41 21.274H40V22.274H41V21.274Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M42 21.2808H41V22.2808H42V21.2808Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M43 21.2877H42V22.2877H43V21.2877Z" fill="#3F1F78"/>
                        <path d="M44 21.2945H43V22.2945H44V21.2945Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M52 21.3493H51V22.3493H52V21.3493Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M53 21.3562H52V22.3562H53V21.3562Z" fill="#3F1F78"/>
                        <path d="M54 21.363H53V22.363H54V21.363Z" fill="#3F1F78"/>
                        <path d="M55 21.3699H54V22.3699H55V21.3699Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M70 21.4726H69V22.4726H70V21.4726Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M71 21.4795H70V22.4795H71V21.4795Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M72 21.4863H71V22.4863H72V21.4863Z" fill="#3F1F78"/>
                        <path d="M73 21.4932H72V22.4932H73V21.4932Z" fill="#3F1F78"/>
                        <path d="M74 21.5H73V22.5H74V21.5Z" fill="#3F1F78"/>
                        <path d="M75 21.5068H74V22.5068H75V21.5068Z" fill="#3F1F78"/>
                        <path d="M76 21.5137H75V22.5137H76V21.5137Z" fill="#3F1F78"/>
                        <path d="M77 21.5205H76V22.5205H77V21.5205Z" fill="#3F1F78"/>
                        <path d="M78 21.5274H77V22.5274H78V21.5274Z" fill="#3F1F78"/>
                        <path d="M79 21.5342H78V22.5342H79V21.5342Z" fill="#3F1F78"/>
                        <path d="M80 21.5411H79V22.5411H80V21.5411Z" fill="#3F1F78"/>
                        <path d="M81 21.5479H80V22.5479H81V21.5479Z" fill="#3F1F78"/>
                        <path d="M82 21.5548H81V22.5548H82V21.5548Z" fill="#3F1F78"/>
                        <path d="M83 21.5616H82V22.5616H83V21.5616Z" fill="#3F1F78"/>
                        <path d="M84 21.5685H83V22.5685H84V21.5685Z" fill="#3F1F78"/>
                        <path d="M85 21.5753H84V22.5753H85V21.5753Z" fill="#3F1F78"/>
                        <path d="M86 21.5822H85V22.5822H86V21.5822Z" fill="#3F1F78"/>
                        <path d="M87 21.589H86V22.589H87V21.589Z" fill="#3F1F78"/>
                        <path d="M88 21.5959H87V22.5959H88V21.5959Z" fill="#3F1F78"/>
                        <path d="M89 21.6027H88V22.6027H89V21.6027Z" fill="#3F1F78"/>
                        <path d="M90 21.6096H89V22.6096H90V21.6096Z" fill="#3F1F78"/>
                        <path d="M91 21.6164H90V22.6164H91V21.6164Z" fill="#3F1F78"/>
                        <path d="M92 21.6233H91V22.6233H92V21.6233Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M15 22.0959H14V23.0959H15V22.0959Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M16 22.1027H15V23.1027H16V22.1027Z" fill="#3F1F78"/>
                        <path d="M17 22.1096H16V23.1096H17V22.1096Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M18 22.1164H17V23.1164H18V22.1164Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M25 22.1644H24V23.1644H25V22.1644Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M26 22.1712H25V23.1712H26V22.1712Z" fill="#3F1F78"/>
                        <path d="M27 22.1781H26V23.1781H27V22.1781Z" fill="#3F1F78"/>
                        <path d="M28 22.1849H27V23.1849H28V22.1849Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M29 22.1918H28V23.1918H29V22.1918Z" fill="#3F1F78"/>
                        <path d="M30 22.1986H29V23.1986H30V22.1986Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M31 22.2055H30V23.2055H31V22.2055Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M39 22.2603H38V23.2603H39V22.2603Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M40 22.2671H39V23.2671H40V22.2671Z" fill="#3F1F78"/>
                        <path d="M41 22.274H40V23.274H41V22.274Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M42 22.2808H41V23.2808H42V22.2808Z" fill="#3F1F78"/>
                        <path d="M43 22.2877H42V23.2877H43V22.2877Z" fill="#3F1F78"/>
                        <path d="M44 22.2945H43V23.2945H44V22.2945Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M52 22.3493H51V23.3493H52V22.3493Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M53 22.3562H52V23.3562H53V22.3562Z" fill="#3F1F78"/>
                        <path d="M54 22.363H53V23.363H54V22.363Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M55 22.3699H54V23.3699H55V22.3699Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M69 22.4658H68V23.4658H69V22.4658Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M70 22.4726H69V23.4726H70V22.4726Z" fill="#3F1F78"/>
                        <path d="M71 22.4795H70V23.4795H71V22.4795Z" fill="#3F1F78"/>
                        <path d="M72 22.4863H71V23.4863H72V22.4863Z" fill="#3F1F78"/>
                        <path d="M73 22.4932H72V23.4932H73V22.4932Z" fill="#3F1F78"/>
                        <path d="M74 22.5H73V23.5H74V22.5Z" fill="#3F1F78"/>
                        <path d="M75 22.5068H74V23.5068H75V22.5068Z" fill="#3F1F78"/>
                        <path d="M76 22.5137H75V23.5137H76V22.5137Z" fill="#3F1F78"/>
                        <path d="M77 22.5205H76V23.5205H77V22.5205Z" fill="#3F1F78"/>
                        <path d="M78 22.5274H77V23.5274H78V22.5274Z" fill="#3F1F78"/>
                        <path d="M79 22.5342H78V23.5342H79V22.5342Z" fill="#3F1F78"/>
                        <path d="M80 22.5411H79V23.5411H80V22.5411Z" fill="#3F1F78"/>
                        <path d="M81 22.5479H80V23.5479H81V22.5479Z" fill="#3F1F78"/>
                        <path d="M82 22.5548H81V23.5548H82V22.5548Z" fill="#3F1F78"/>
                        <path d="M83 22.5616H82V23.5616H83V22.5616Z" fill="#3F1F78"/>
                        <path d="M84 22.5685H83V23.5685H84V22.5685Z" fill="#3F1F78"/>
                        <path d="M85 22.5753H84V23.5753H85V22.5753Z" fill="#3F1F78"/>
                        <path d="M86 22.5822H85V23.5822H86V22.5822Z" fill="#3F1F78"/>
                        <path d="M87 22.589H86V23.589H87V22.589Z" fill="#3F1F78"/>
                        <path d="M88 22.5959H87V23.5959H88V22.5959Z" fill="#3F1F78"/>
                        <path d="M89 22.6027H88V23.6027H89V22.6027Z" fill="#3F1F78"/>
                        <path d="M90 22.6096H89V23.6096H90V22.6096Z" fill="#3F1F78"/>
                        <path d="M91 22.6164H90V23.6164H91V22.6164Z" fill="#3F1F78"/>
                        <path d="M92 22.6233H91V23.6233H92V22.6233Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M15 23.0959H14V24.0959H15V23.0959Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M16 23.1027H15V24.1027H16V23.1027Z" fill="#3F1F78"/>
                        <path d="M17 23.1096H16V24.1096H17V23.1096Z" fill="#3F1F78"/>
                        <path d="M18 23.1164H17V24.1164H18V23.1164Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M24 23.1575H23V24.1575H24V23.1575Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M25 23.1644H24V24.1644H25V23.1644Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M26 23.1712H25V24.1712H26V23.1712Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M27 23.1781H26V24.1781H27V23.1781Z" fill="#3F1F78"/>
                        <path d="M28 23.1849H27V24.1849H28V23.1849Z" fill="#3F1F78"/>
                        <path d="M29 23.1918H28V24.1918H29V23.1918Z" fill="#3F1F78"/>
                        <path d="M30 23.1986H29V24.1986H30V23.1986Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M39 23.2603H38V24.2603H39V23.2603Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M40 23.2671H39V24.2671H40V23.2671Z" fill="#3F1F78"/>
                        <path d="M41 23.274H40V24.274H41V23.274Z" fill="#3F1F78"/>
                        <path d="M42 23.2808H41V24.2808H42V23.2808Z" fill="#3F1F78"/>
                        <path d="M43 23.2877H42V24.2877H43V23.2877Z" fill="#3F1F78"/>
                        <path d="M44 23.2945H43V24.2945H44V23.2945Z" fill="#412077" fill-opacity="0.309804"/>
                        <path d="M45 23.3014H44V24.3014H45V23.3014Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M46 23.3082H45V24.3082H46V23.3082Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M51 23.3425H50V24.3425H51V23.3425Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M52 23.3493H51V24.3493H52V23.3493Z" fill="#3F1F78"/>
                        <path d="M53 23.3562H52V24.3562H53V23.3562Z" fill="#3F1F78"/>
                        <path d="M54 23.363H53V24.363H54V23.363Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M68 23.4589H67V24.4589H68V23.4589Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M69 23.4658H68V24.4658H69V23.4658Z" fill="#3F1F78"/>
                        <path d="M70 23.4726H69V24.4726H70V23.4726Z" fill="#3F1F78"/>
                        <path d="M71 23.4795H70V24.4795H71V23.4795Z" fill="#3F1F78"/>
                        <path d="M72 23.4863H71V24.4863H72V23.4863Z" fill="#3F1F78"/>
                        <path d="M73 23.4932H72V24.4932H73V23.4932Z" fill="#3F1F78"/>
                        <path d="M74 23.5H73V24.5H74V23.5Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M75 23.5068H74V24.5068H75V23.5068Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M76 23.5137H75V24.5137H76V23.5137Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M77 23.5205H76V24.5205H77V23.5205Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M78 23.5274H77V24.5274H78V23.5274Z" fill="#3F1F78"/>
                        <path d="M79 23.5342H78V24.5342H79V23.5342Z" fill="#3F1F78"/>
                        <path d="M80 23.5411H79V24.5411H80V23.5411Z" fill="#3F1F78"/>
                        <path d="M81 23.5479H80V24.5479H81V23.5479Z" fill="#3F1F78"/>
                        <path d="M82 23.5548H81V24.5548H82V23.5548Z" fill="#3F1F78"/>
                        <path d="M83 23.5616H82V24.5616H83V23.5616Z" fill="#3F1F78"/>
                        <path d="M84 23.5685H83V24.5685H84V23.5685Z" fill="#3F1F78"/>
                        <path d="M85 23.5753H84V24.5753H85V23.5753Z" fill="#3F1F78"/>
                        <path d="M86 23.5822H85V24.5822H86V23.5822Z" fill="#3F1F78"/>
                        <path d="M87 23.589H86V24.589H87V23.589Z" fill="#3F1F78"/>
                        <path d="M88 23.5959H87V24.5959H88V23.5959Z" fill="#3F1F78"/>
                        <path d="M89 23.6027H88V24.6027H89V23.6027Z" fill="#3F1F78"/>
                        <path d="M90 23.6096H89V24.6096H90V23.6096Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M91 23.6164H90V24.6164H91V23.6164Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M116 23.7877H115V24.7877H116V23.7877Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M117 23.7945H116V24.7945H117V23.7945Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M118 23.8014H117V24.8014H118V23.8014Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M119 23.8082H118V24.8082H119V23.8082Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M16 24.1027H15V25.1027H16V24.1027Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M17 24.1096H16V25.1096H17V24.1096Z" fill="#3F1F78"/>
                        <path d="M18 24.1164H17V25.1164H18V24.1164Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M19 24.1233H18V25.1233H19V24.1233Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M22 24.1438H21V25.1438H22V24.1438Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M23 24.1507H22V25.1507H23V24.1507Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M24 24.1575H23V25.1575H24V24.1575Z" fill="#3F1F78"/>
                        <path d="M25 24.1644H24V25.1644H25V24.1644Z" fill="#3F1F78"/>
                        <path d="M26 24.1712H25V25.1712H26V24.1712Z" fill="#3F1F78"/>
                        <path d="M27 24.1781H26V25.1781H27V24.1781Z" fill="#3F1F78"/>
                        <path d="M28 24.1849H27V25.1849H28V24.1849Z" fill="#3F1F78"/>
                        <path d="M29 24.1918H28V25.1918H29V24.1918Z" fill="#3F1F78"/>
                        <path d="M30 24.1986H29V25.1986H30V24.1986Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M39 24.2603H38V25.2603H39V24.2603Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M40 24.2671H39V25.2671H40V24.2671Z" fill="#3F1F78"/>
                        <path d="M41 24.274H40V25.274H41V24.274Z" fill="#3F1F78"/>
                        <path d="M42 24.2808H41V25.2808H42V24.2808Z" fill="#3F1F78"/>
                        <path d="M43 24.2877H42V25.2877H43V24.2877Z" fill="#3F1F78"/>
                        <path d="M44 24.2945H43V25.2945H44V24.2945Z" fill="#3F1F78"/>
                        <path d="M45 24.3014H44V25.3014H45V24.3014Z" fill="#3F1F78"/>
                        <path d="M46 24.3082H45V25.3082H46V24.3082Z" fill="#3F1F78"/>
                        <path d="M47 24.3151H46V25.3151H47V24.3151Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M51 24.3425H50V25.3425H51V24.3425Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M52 24.3493H51V25.3493H52V24.3493Z" fill="#3F1F78"/>
                        <path d="M53 24.3562H52V25.3562H53V24.3562Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M54 24.363H53V25.363H54V24.363Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M67 24.4521H66V25.4521H67V24.4521Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M68 24.4589H67V25.4589H68V24.4589Z" fill="#3F1F78"/>
                        <path d="M69 24.4658H68V25.4658H69V24.4658Z" fill="#3F1F78"/>
                        <path d="M70 24.4726H69V25.4726H70V24.4726Z" fill="#3F1F78"/>
                        <path d="M71 24.4795H70V25.4795H71V24.4795Z" fill="#3F1F78"/>
                        <path d="M72 24.4863H71V25.4863H72V24.4863Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M73 24.4932H72V25.4932H73V24.4932Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M78 24.5274H77V25.5274H78V24.5274Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M79 24.5342H78V25.5342H79V24.5342Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M80 24.5411H79V25.5411H80V24.5411Z" fill="#3F1F78"/>
                        <path d="M81 24.5479H80V25.5479H81V24.5479Z" fill="#3F1F78"/>
                        <path d="M82 24.5548H81V25.5548H82V24.5548Z" fill="#3F1F78"/>
                        <path d="M83 24.5616H82V25.5616H83V24.5616Z" fill="#3F1F78"/>
                        <path d="M84 24.5685H83V25.5685H84V24.5685Z" fill="#3F1F78"/>
                        <path d="M85 24.5753H84V25.5753H85V24.5753Z" fill="#3F1F78"/>
                        <path d="M86 24.5822H85V25.5822H86V24.5822Z" fill="#3F1F78"/>
                        <path d="M87 24.589H86V25.589H87V24.589Z" fill="#3F1F78"/>
                        <path d="M88 24.5959H87V25.5959H88V24.5959Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M89 24.6027H88V25.6027H89V24.6027Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M90 24.6096H89V25.6096H90V24.6096Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M115 24.7808H114V25.7808H115V24.7808Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M116 24.7877H115V25.7877H116V24.7877Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M117 24.7945H116V25.7945H117V24.7945Z" fill="#3F1F78"/>
                        <path d="M118 24.8014H117V25.8014H118V24.8014Z" fill="#3F1F78"/>
                        <path d="M119 24.8082H118V25.8082H119V24.8082Z" fill="#3F1F78"/>
                        <path d="M120 24.8151H119V25.8151H120V24.8151Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M16 25.1027H15V26.1027H16V25.1027Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M17 25.1096H16V26.1096H17V25.1096Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M18 25.1164H17V26.1164H18V25.1164Z" fill="#3F1F78"/>
                        <path d="M19 25.1233H18V26.1233H19V25.1233Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M21 25.137H20V26.137H21V25.137Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M22 25.1438H21V26.1438H22V25.1438Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M23 25.1507H22V26.1507H23V25.1507Z" fill="#3F1F78"/>
                        <path d="M24 25.1575H23V26.1575H24V25.1575Z" fill="#3F1F78"/>
                        <path d="M25 25.1644H24V26.1644H25V25.1644Z" fill="#3F1F78"/>
                        <path d="M26 25.1712H25V26.1712H26V25.1712Z" fill="#3F1F78"/>
                        <path d="M27 25.1781H26V26.1781H27V25.1781Z" fill="#3F1F78"/>
                        <path d="M28 25.1849H27V26.1849H28V25.1849Z" fill="#3F1F78"/>
                        <path d="M29 25.1918H28V26.1918H29V25.1918Z" fill="#3F1F78"/>
                        <path d="M30 25.1986H29V26.1986H30V25.1986Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M40 25.2671H39V26.2671H40V25.2671Z" fill="#3F1F78"/>
                        <path d="M41 25.274H40V26.274H41V25.274Z" fill="#3F1F78"/>
                        <path d="M42 25.2808H41V26.2808H42V25.2808Z" fill="#3F1F78"/>
                        <path d="M43 25.2877H42V26.2877H43V25.2877Z" fill="#3F1F78"/>
                        <path d="M44 25.2945H43V26.2945H44V25.2945Z" fill="#3F1F78"/>
                        <path d="M45 25.3014H44V26.3014H45V25.3014Z" fill="#3F1F78"/>
                        <path d="M46 25.3082H45V26.3082H46V25.3082Z" fill="#3F1F78"/>
                        <path d="M47 25.3151H46V26.3151H47V25.3151Z" fill="#3F1F78"/>
                        <path d="M48 25.3219H47V26.3219H48V25.3219Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M50 25.3356H49V26.3356H50V25.3356Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M51 25.3425H50V26.3425H51V25.3425Z" fill="#3F1F78"/>
                        <path d="M52 25.3493H51V26.3493H52V25.3493Z" fill="#3F1F78"/>
                        <path d="M53 25.3562H52V26.3562H53V25.3562Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M67 25.4521H66V26.4521H67V25.4521Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M68 25.4589H67V26.4589H68V25.4589Z" fill="#3F1F78"/>
                        <path d="M69 25.4658H68V26.4658H69V25.4658Z" fill="#3F1F78"/>
                        <path d="M70 25.4726H69V26.4726H70V25.4726Z" fill="#3F1F78"/>
                        <path d="M71 25.4795H70V26.4795H71V25.4795Z" fill="#3F1F78"/>
                        <path d="M72 25.4863H71V26.4863H72V25.4863Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M79 25.5342H78V26.5342H79V25.5342Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M80 25.5411H79V26.5411H80V25.5411Z" fill="#3F1F78"/>
                        <path d="M81 25.5479H80V26.5479H81V25.5479Z" fill="#3F1F78"/>
                        <path d="M82 25.5548H81V26.5548H82V25.5548Z" fill="#3F1F78"/>
                        <path d="M83 25.5616H82V26.5616H83V25.5616Z" fill="#3F1F78"/>
                        <path d="M84 25.5685H83V26.5685H84V25.5685Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M85 25.5753H84V26.5753H85V25.5753Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M86 25.5822H85V26.5822H86V25.5822Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M87 25.589H86V26.589H87V25.589Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M114 25.774H113V26.774H114V25.774Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M115 25.7808H114V26.7808H115V25.7808Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M116 25.7877H115V26.7877H116V25.7877Z" fill="#3F1F78"/>
                        <path d="M117 25.7945H116V26.7945H117V25.7945Z" fill="#3F1F78"/>
                        <path d="M118 25.8014H117V26.8014H118V25.8014Z" fill="#3F1F78"/>
                        <path d="M119 25.8082H118V26.8082H119V25.8082Z" fill="#3F1F78"/>
                        <path d="M120 25.8151H119V26.8151H120V25.8151Z" fill="#412077" fill-opacity="0.309804"/>
                        <path d="M17 26.1096H16V27.1096H17V26.1096Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M18 26.1164H17V27.1164H18V26.1164Z" fill="#3F1F78"/>
                        <path d="M19 26.1233H18V27.1233H19V26.1233Z" fill="#3F1F78"/>
                        <path d="M20 26.1301H19V27.1301H20V26.1301Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M21 26.137H20V27.137H21V26.137Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M22 26.1438H21V27.1438H22V26.1438Z" fill="#3F1F78"/>
                        <path d="M23 26.1507H22V27.1507H23V26.1507Z" fill="#3F1F78"/>
                        <path d="M24 26.1575H23V27.1575H24V26.1575Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M25 26.1644H24V27.1644H25V26.1644Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M26 26.1712H25V27.1712H26V26.1712Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M27 26.1781H26V27.1781H27V26.1781Z" fill="#3F1F78"/>
                        <path d="M28 26.1849H27V27.1849H28V26.1849Z" fill="#3F1F78"/>
                        <path d="M29 26.1918H28V27.1918H29V26.1918Z" fill="#3F1F78"/>
                        <path d="M30 26.1986H29V27.1986H30V26.1986Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M39 26.2603H38V27.2603H39V26.2603Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M40 26.2671H39V27.2671H40V26.2671Z" fill="#3F1F78"/>
                        <path d="M41 26.274H40V27.274H41V26.274Z" fill="#3F1F78"/>
                        <path d="M42 26.2808H41V27.2808H42V26.2808Z" fill="#3F1F78"/>
                        <path d="M43 26.2877H42V27.2877H43V26.2877Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M44 26.2945H43V27.2945H44V26.2945Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M45 26.3014H44V27.3014H45V26.3014Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M46 26.3082H45V27.3082H46V26.3082Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M47 26.3151H46V27.3151H47V26.3151Z" fill="#3F1F78"/>
                        <path d="M48 26.3219H47V27.3219H48V26.3219Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M49 26.3288H48V27.3288H49V26.3288Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M50 26.3356H49V27.3356H50V26.3356Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M51 26.3425H50V27.3425H51V26.3425Z" fill="#3F1F78"/>
                        <path d="M52 26.3493H51V27.3493H52V26.3493Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M67 26.4521H66V27.4521H67V26.4521Z" fill="#3F1F78"/>
                        <path d="M68 26.4589H67V27.4589H68V26.4589Z" fill="#3F1F78"/>
                        <path d="M69 26.4658H68V27.4658H69V26.4658Z" fill="#3F1F78"/>
                        <path d="M70 26.4726H69V27.4726H70V26.4726Z" fill="#3F1F78"/>
                        <path d="M71 26.4795H70V27.4795H71V26.4795Z" fill="#3F1F78"/>
                        <path d="M72 26.4863H71V27.4863H72V26.4863Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M73 26.4932H72V27.4932H73V26.4932Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M74 26.5H73V27.5H74V26.5Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M78 26.5274H77V27.5274H78V26.5274Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M79 26.5342H78V27.5342H79V26.5342Z" fill="#3F1F78"/>
                        <path d="M80 26.5411H79V27.5411H80V26.5411Z" fill="#3F1F78"/>
                        <path d="M81 26.5479H80V27.5479H81V26.5479Z" fill="#3F1F78"/>
                        <path d="M82 26.5548H81V27.5548H82V26.5548Z" fill="#3F1F78"/>
                        <path d="M83 26.5616H82V27.5616H83V26.5616Z" fill="#3F1F78"/>
                        <path d="M84 26.5685H83V27.5685H84V26.5685Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M113 26.7671H112V27.7671H113V26.7671Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M114 26.774H113V27.774H114V26.774Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M115 26.7808H114V27.7808H115V26.7808Z" fill="#3F1F78"/>
                        <path d="M116 26.7877H115V27.7877H116V26.7877Z" fill="#3F1F78"/>
                        <path d="M117 26.7945H116V27.7945H117V26.7945Z" fill="#3F1F78"/>
                        <path d="M118 26.8014H117V27.8014H118V26.8014Z" fill="#3F1F78"/>
                        <path d="M119 26.8082H118V27.8082H119V26.8082Z" fill="#3F1F78"/>
                        <path d="M120 26.8151H119V27.8151H120V26.8151Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M18 27.1164H17V28.1164H18V27.1164Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M19 27.1233H18V28.1233H19V27.1233Z" fill="#3F1F78"/>
                        <path d="M20 27.1301H19V28.1301H20V27.1301Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M21 27.137H20V28.137H21V27.137Z" fill="#402079" fill-opacity="0.811765"/>
                        <path d="M22 27.1438H21V28.1438H22V27.1438Z" fill="#3F1F78"/>
                        <path d="M23 27.1507H22V28.1507H23V27.1507Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M26 27.1712H25V28.1712H26V27.1712Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M27 27.1781H26V28.1781H27V27.1781Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M28 27.1849H27V28.1849H28V27.1849Z" fill="#3F1F78"/>
                        <path d="M29 27.1918H28V28.1918H29V27.1918Z" fill="#3F1F78"/>
                        <path d="M30 27.1986H29V28.1986H30V27.1986Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M39 27.2603H38V28.2603H39V27.2603Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M40 27.2671H39V28.2671H40V27.2671Z" fill="#3F1F78"/>
                        <path d="M41 27.274H40V28.274H41V27.274Z" fill="#3F1F78"/>
                        <path d="M42 27.2808H41V28.2808H42V27.2808Z" fill="#3F1F78"/>
                        <path d="M43 27.2877H42V28.2877H43V27.2877Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M46 27.3082H45V28.3082H46V27.3082Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M47 27.3151H46V28.3151H47V27.3151Z" fill="#3F1F78"/>
                        <path d="M48 27.3219H47V28.3219H48V27.3219Z" fill="#3F1F78"/>
                        <path d="M49 27.3288H48V28.3288H49V27.3288Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M50 27.3356H49V28.3356H50V27.3356Z" fill="#3F1F78"/>
                        <path d="M51 27.3425H50V28.3425H51V27.3425Z" fill="#3F1F78"/>
                        <path d="M52 27.3493H51V28.3493H52V27.3493Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M67 27.4521H66V28.4521H67V27.4521Z" fill="#3F1F78"/>
                        <path d="M68 27.4589H67V28.4589H68V27.4589Z" fill="#3F1F78"/>
                        <path d="M69 27.4658H68V28.4658H69V27.4658Z" fill="#3F1F78"/>
                        <path d="M70 27.4726H69V28.4726H70V27.4726Z" fill="#3F1F78"/>
                        <path d="M71 27.4795H70V28.4795H71V27.4795Z" fill="#3F1F78"/>
                        <path d="M72 27.4863H71V28.4863H72V27.4863Z" fill="#3F1F78"/>
                        <path d="M73 27.4932H72V28.4932H73V27.4932Z" fill="#3F1F78"/>
                        <path d="M74 27.5H73V28.5H74V27.5Z" fill="#3F1F78"/>
                        <path d="M75 27.5068H74V28.5068H75V27.5068Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M78 27.5274H77V28.5274H78V27.5274Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M79 27.5342H78V28.5342H79V27.5342Z" fill="#3F1F78"/>
                        <path d="M80 27.5411H79V28.5411H80V27.5411Z" fill="#3F1F78"/>
                        <path d="M81 27.5479H80V28.5479H81V27.5479Z" fill="#3F1F78"/>
                        <path d="M82 27.5548H81V28.5548H82V27.5548Z" fill="#3F1F78"/>
                        <path d="M83 27.5616H82V28.5616H83V27.5616Z" fill="#3F1F78"/>
                        <path d="M84 27.5685H83V28.5685H84V27.5685Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M88 27.5959H87V28.5959H88V27.5959Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M89 27.6027H88V28.6027H89V27.6027Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M90 27.6096H89V28.6096H90V27.6096Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M91 27.6164H90V28.6164H91V27.6164Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M92 27.6233H91V28.6233H92V27.6233Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M104 27.7055H103V28.7055H104V27.7055Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M105 27.7123H104V28.7123H105V27.7123Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M106 27.7192H105V28.7192H106V27.7192Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M107 27.726H106V28.726H107V27.726Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M108 27.7329H107V28.7329H108V27.7329Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M113 27.7671H112V28.7671H113V27.7671Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M114 27.774H113V28.774H114V27.774Z" fill="#3F1F78"/>
                        <path d="M115 27.7808H114V28.7808H115V27.7808Z" fill="#3F1F78"/>
                        <path d="M116 27.7877H115V28.7877H116V27.7877Z" fill="#3F1F78"/>
                        <path d="M117 27.7945H116V28.7945H117V27.7945Z" fill="#3F1F78"/>
                        <path d="M118 27.8014H117V28.8014H118V27.8014Z" fill="#3F1F78"/>
                        <path d="M119 27.8082H118V28.8082H119V27.8082Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M120 27.8151H119V28.8151H120V27.8151Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M121 27.8219H120V28.8219H121V27.8219Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M126 27.8562H125V28.8562H126V27.8562Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M127 27.863H126V28.863H127V27.863Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M128 27.8699H127V28.8699H128V27.8699Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M18 28.1164H17V29.1164H18V28.1164Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M19 28.1233H18V29.1233H19V28.1233Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M20 28.1301H19V29.1301H20V28.1301Z" fill="#3F1F78"/>
                        <path d="M21 28.137H20V29.137H21V28.137Z" fill="#3F1F78"/>
                        <path d="M22 28.1438H21V29.1438H22V28.1438Z" fill="#3F1F78"/>
                        <path d="M23 28.1507H22V29.1507H23V28.1507Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M27 28.1781H26V29.1781H27V28.1781Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M28 28.1849H27V29.1849H28V28.1849Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M29 28.1918H28V29.1918H29V28.1918Z" fill="#3F1F78"/>
                        <path d="M30 28.1986H29V29.1986H30V28.1986Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M39 28.2603H38V29.2603H39V28.2603Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M40 28.2671H39V29.2671H40V28.2671Z" fill="#3F1F78"/>
                        <path d="M41 28.274H40V29.274H41V28.274Z" fill="#3F1F78"/>
                        <path d="M42 28.2808H41V29.2808H42V28.2808Z" fill="#3E1E77" fill-opacity="0.435294"/>
                        <path d="M46 28.3082H45V29.3082H46V28.3082Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M47 28.3151H46V29.3151H47V28.3151Z" fill="#3F1F78"/>
                        <path d="M48 28.3219H47V29.3219H48V28.3219Z" fill="#3F1F78"/>
                        <path d="M49 28.3288H48V29.3288H49V28.3288Z" fill="#3F1F78"/>
                        <path d="M50 28.3356H49V29.3356H50V28.3356Z" fill="#3F1F78"/>
                        <path d="M51 28.3425H50V29.3425H51V28.3425Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M67 28.4521H66V29.4521H67V28.4521Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M68 28.4589H67V29.4589H68V28.4589Z" fill="#3F1F78"/>
                        <path d="M69 28.4658H68V29.4658H69V28.4658Z" fill="#3F1F78"/>
                        <path d="M70 28.4726H69V29.4726H70V28.4726Z" fill="#3F1F78"/>
                        <path d="M71 28.4795H70V29.4795H71V28.4795Z" fill="#3F1F78"/>
                        <path d="M72 28.4863H71V29.4863H72V28.4863Z" fill="#3F1F78"/>
                        <path d="M73 28.4932H72V29.4932H73V28.4932Z" fill="#3F1F78"/>
                        <path d="M74 28.5H73V29.5H74V28.5Z" fill="#3F1F78"/>
                        <path d="M75 28.5068H74V29.5068H75V28.5068Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M77 28.5205H76V29.5205H77V28.5205Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M78 28.5274H77V29.5274H78V28.5274Z" fill="#3F1F78"/>
                        <path d="M79 28.5342H78V29.5342H79V28.5342Z" fill="#3F1F78"/>
                        <path d="M80 28.5411H79V29.5411H80V28.5411Z" fill="#3F1F78"/>
                        <path d="M81 28.5479H80V29.5479H81V28.5479Z" fill="#3F1F78"/>
                        <path d="M82 28.5548H81V29.5548H82V28.5548Z" fill="#3F1F78"/>
                        <path d="M83 28.5616H82V29.5616H83V28.5616Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M87 28.589H86V29.589H87V28.589Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M88 28.5959H87V29.5959H88V28.5959Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M89 28.6027H88V29.6027H89V28.6027Z" fill="#3F1F78"/>
                        <path d="M90 28.6096H89V29.6096H90V28.6096Z" fill="#3F1F78"/>
                        <path d="M91 28.6164H90V29.6164H91V28.6164Z" fill="#3F1F78"/>
                        <path d="M92 28.6233H91V29.6233H92V28.6233Z" fill="#3F1F78"/>
                        <path d="M93 28.6301H92V29.6301H93V28.6301Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M94 28.637H93V29.637H94V28.637Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M95 28.6438H94V29.6438H95V28.6438Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M96 28.6507H95V29.6507H96V28.6507Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M101 28.6849H100V29.6849H101V28.6849Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M102 28.6918H101V29.6918H102V28.6918Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M103 28.6986H102V29.6986H103V28.6986Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M104 28.7055H103V29.7055H104V28.7055Z" fill="#3F1F78"/>
                        <path d="M105 28.7123H104V29.7123H105V28.7123Z" fill="#3F1F78"/>
                        <path d="M106 28.7192H105V29.7192H106V28.7192Z" fill="#3F1F78"/>
                        <path d="M107 28.726H106V29.726H107V28.726Z" fill="#3F1F78"/>
                        <path d="M108 28.7329H107V29.7329H108V28.7329Z" fill="#3F1F78"/>
                        <path d="M109 28.7397H108V29.7397H109V28.7397Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M110 28.7466H109V29.7466H110V28.7466Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M112 28.7603H111V29.7603H112V28.7603Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M113 28.7671H112V29.7671H113V28.7671Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M114 28.774H113V29.774H114V28.774Z" fill="#3F1F78"/>
                        <path d="M115 28.7808H114V29.7808H115V28.7808Z" fill="#3F1F78"/>
                        <path d="M116 28.7877H115V29.7877H116V28.7877Z" fill="#3F1F78"/>
                        <path d="M117 28.7945H116V29.7945H117V28.7945Z" fill="#3F1F78"/>
                        <path d="M118 28.8014H117V29.8014H118V28.8014Z" fill="#3F1F78"/>
                        <path d="M119 28.8082H118V29.8082H119V28.8082Z" fill="#3F1F78"/>
                        <path d="M120 28.8151H119V29.8151H120V28.8151Z" fill="#3F1F78"/>
                        <path d="M121 28.8219H120V29.8219H121V28.8219Z" fill="#3F1F78"/>
                        <path d="M122 28.8288H121V29.8288H122V28.8288Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M125 28.8493H124V29.8493H125V28.8493Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M126 28.8562H125V29.8562H126V28.8562Z" fill="#3F1F78"/>
                        <path d="M127 28.863H126V29.863H127V28.863Z" fill="#3F1F78"/>
                        <path d="M128 28.8699H127V29.8699H128V28.8699Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M129 28.8767H128V29.8767H129V28.8767Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M132 28.8973H131V29.8973H132V28.8973Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M133 28.9041H132V29.9041H133V28.9041Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M134 28.911H133V29.911H134V28.911Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M135 28.9178H134V29.9178H135V28.9178Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M136 28.9247H135V29.9247H136V28.9247Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M19 29.1233H18V30.1233H19V29.1233Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M20 29.1301H19V30.1301H20V29.1301Z" fill="#3F1F78"/>
                        <path d="M21 29.137H20V30.137H21V29.137Z" fill="#3F1F78"/>
                        <path d="M22 29.1438H21V30.1438H22V29.1438Z" fill="#3F1F78"/>
                        <path d="M23 29.1507H22V30.1507H23V29.1507Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M28 29.1849H27V30.1849H28V29.1849Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M29 29.1918H28V30.1918H29V29.1918Z" fill="#3F1F78"/>
                        <path d="M30 29.1986H29V30.1986H30V29.1986Z" fill="#3F1F78"/>
                        <path d="M31 29.2055H30V30.2055H31V29.2055Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M39 29.2603H38V30.2603H39V29.2603Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M40 29.2671H39V30.2671H40V29.2671Z" fill="#3F1F78"/>
                        <path d="M41 29.274H40V30.274H41V29.274Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M46 29.3082H45V30.3082H46V29.3082Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M47 29.3151H46V30.3151H47V29.3151Z" fill="#3F1F78"/>
                        <path d="M48 29.3219H47V30.3219H48V29.3219Z" fill="#3F1F78"/>
                        <path d="M49 29.3288H48V30.3288H49V29.3288Z" fill="#3F1F78"/>
                        <path d="M50 29.3356H49V30.3356H50V29.3356Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M67 29.4521H66V30.4521H67V29.4521Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M68 29.4589H67V30.4589H68V29.4589Z" fill="#3F1F78"/>
                        <path d="M69 29.4658H68V30.4658H69V29.4658Z" fill="#3F1F78"/>
                        <path d="M70 29.4726H69V30.4726H70V29.4726Z" fill="#3F1F78"/>
                        <path d="M71 29.4795H70V30.4795H71V29.4795Z" fill="#3F1F78"/>
                        <path d="M72 29.4863H71V30.4863H72V29.4863Z" fill="#3F1F78"/>
                        <path d="M73 29.4932H72V30.4932H73V29.4932Z" fill="#3F1F78"/>
                        <path d="M74 29.5H73V30.5H74V29.5Z" fill="#3F1F78"/>
                        <path d="M75 29.5068H74V30.5068H75V29.5068Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M77 29.5205H76V30.5205H77V29.5205Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M78 29.5274H77V30.5274H78V29.5274Z" fill="#3F1F78"/>
                        <path d="M79 29.5342H78V30.5342H79V29.5342Z" fill="#3F1F78"/>
                        <path d="M80 29.5411H79V30.5411H80V29.5411Z" fill="#3F1F78"/>
                        <path d="M81 29.5479H80V30.5479H81V29.5479Z" fill="#3F1F78"/>
                        <path d="M82 29.5548H81V30.5548H82V29.5548Z" fill="#3F1F78"/>
                        <path d="M83 29.5616H82V30.5616H83V29.5616Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M86 29.5822H85V30.5822H86V29.5822Z" fill="#402078" fill-opacity="0.564706"/>
                        <path d="M87 29.589H86V30.589H87V29.589Z" fill="#3F1F78"/>
                        <path d="M88 29.5959H87V30.5959H88V29.5959Z" fill="#3F1F78"/>
                        <path d="M89 29.6027H88V30.6027H89V29.6027Z" fill="#3F1F78"/>
                        <path d="M90 29.6096H89V30.6096H90V29.6096Z" fill="#3F1F78"/>
                        <path d="M91 29.6164H90V30.6164H91V29.6164Z" fill="#3F1F78"/>
                        <path d="M92 29.6233H91V30.6233H92V29.6233Z" fill="#3F1F78"/>
                        <path d="M93 29.6301H92V30.6301H93V29.6301Z" fill="#3F1F78"/>
                        <path d="M94 29.637H93V30.637H94V29.637Z" fill="#3F1F78"/>
                        <path d="M95 29.6438H94V30.6438H95V29.6438Z" fill="#3F1F78"/>
                        <path d="M96 29.6507H95V30.6507H96V29.6507Z" fill="#3F1F78"/>
                        <path d="M97 29.6575H96V30.6575H97V29.6575Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M100 29.6781H99V30.6781H100V29.6781Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M101 29.6849H100V30.6849H101V29.6849Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M102 29.6918H101V30.6918H102V29.6918Z" fill="#3F1F78"/>
                        <path d="M103 29.6986H102V30.6986H103V29.6986Z" fill="#3F1F78"/>
                        <path d="M104 29.7055H103V30.7055H104V29.7055Z" fill="#3F1F78"/>
                        <path d="M105 29.7123H104V30.7123H105V29.7123Z" fill="#3F1F78"/>
                        <path d="M106 29.7192H105V30.7192H106V29.7192Z" fill="#3F1F78"/>
                        <path d="M107 29.726H106V30.726H107V29.726Z" fill="#3F1F78"/>
                        <path d="M108 29.7329H107V30.7329H108V29.7329Z" fill="#3F1F78"/>
                        <path d="M109 29.7397H108V30.7397H109V29.7397Z" fill="#3F1F78"/>
                        <path d="M110 29.7466H109V30.7466H110V29.7466Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M112 29.7603H111V30.7603H112V29.7603Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M113 29.7671H112V30.7671H113V29.7671Z" fill="#3F1F78"/>
                        <path d="M114 29.774H113V30.774H114V29.774Z" fill="#3F1F78"/>
                        <path d="M115 29.7808H114V30.7808H115V29.7808Z" fill="#3F1F78"/>
                        <path d="M116 29.7877H115V30.7877H116V29.7877Z" fill="#3F1F78"/>
                        <path d="M117 29.7945H116V30.7945H117V29.7945Z" fill="#3F1F78"/>
                        <path d="M118 29.8014H117V30.8014H118V29.8014Z" fill="#3F1F78"/>
                        <path d="M119 29.8082H118V30.8082H119V29.8082Z" fill="#3F1F78"/>
                        <path d="M120 29.8151H119V30.8151H120V29.8151Z" fill="#3F1F78"/>
                        <path d="M121 29.8219H120V30.8219H121V29.8219Z" fill="#3F1F78"/>
                        <path d="M122 29.8288H121V30.8288H122V29.8288Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M124 29.8425H123V30.8425H124V29.8425Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M125 29.8493H124V30.8493H125V29.8493Z" fill="#3F1F78"/>
                        <path d="M126 29.8562H125V30.8562H126V29.8562Z" fill="#3F1F78"/>
                        <path d="M127 29.863H126V30.863H127V29.863Z" fill="#3F1F78"/>
                        <path d="M128 29.8699H127V30.8699H128V29.8699Z" fill="#3F1F78"/>
                        <path d="M129 29.8767H128V30.8767H129V29.8767Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M131 29.8904H130V30.8904H131V29.8904Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M132 29.8973H131V30.8973H132V29.8973Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M133 29.9041H132V30.9041H133V29.9041Z" fill="#3F1F78"/>
                        <path d="M134 29.911H133V30.911H134V29.911Z" fill="#3F1F78"/>
                        <path d="M135 29.9178H134V30.9178H135V29.9178Z" fill="#3F1F78"/>
                        <path d="M136 29.9247H135V30.9247H136V29.9247Z" fill="#3F1F78"/>
                        <path d="M137 29.9315H136V30.9315H137V29.9315Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M20 30.1301H19V31.1301H20V30.1301Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M21 30.137H20V31.137H21V30.137Z" fill="#3F1F78"/>
                        <path d="M22 30.1438H21V31.1438H22V30.1438Z" fill="#3F1F78"/>
                        <path d="M23 30.1507H22V31.1507H23V30.1507Z" fill="#3F1F78"/>
                        <path d="M24 30.1575H23V31.1575H24V30.1575Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M28 30.1849H27V31.1849H28V30.1849Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M29 30.1918H28V31.1918H29V30.1918Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M30 30.1986H29V31.1986H30V30.1986Z" fill="#3F1F78"/>
                        <path d="M31 30.2055H30V31.2055H31V30.2055Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M38 30.2534H37V31.2534H38V30.2534Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M39 30.2603H38V31.2603H39V30.2603Z" fill="#3F1F78"/>
                        <path d="M40 30.2671H39V31.2671H40V30.2671Z" fill="#3F1F78"/>
                        <path d="M41 30.274H40V31.274H41V30.274Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M46 30.3082H45V31.3082H46V30.3082Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M47 30.3151H46V31.3151H47V30.3151Z" fill="#3F1F78"/>
                        <path d="M48 30.3219H47V31.3219H48V30.3219Z" fill="#3F1F78"/>
                        <path d="M49 30.3288H48V31.3288H49V30.3288Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M50 30.3356H49V31.3356H50V30.3356Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M68 30.4589H67V31.4589H68V30.4589Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M69 30.4658H68V31.4658H69V30.4658Z" fill="#3F1F78"/>
                        <path d="M70 30.4726H69V31.4726H70V30.4726Z" fill="#3F1F78"/>
                        <path d="M71 30.4795H70V31.4795H71V30.4795Z" fill="#3F1F78"/>
                        <path d="M72 30.4863H71V31.4863H72V30.4863Z" fill="#3F1F78"/>
                        <path d="M73 30.4932H72V31.4932H73V30.4932Z" fill="#3F1F78"/>
                        <path d="M74 30.5H73V31.5H74V30.5Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M75 30.5068H74V31.5068H75V30.5068Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M76 30.5137H75V31.5137H76V30.5137Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M77 30.5205H76V31.5205H77V30.5205Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M78 30.5274H77V31.5274H78V30.5274Z" fill="#3F1F78"/>
                        <path d="M79 30.5342H78V31.5342H79V30.5342Z" fill="#3F1F78"/>
                        <path d="M80 30.5411H79V31.5411H80V30.5411Z" fill="#3F1F78"/>
                        <path d="M81 30.5479H80V31.5479H81V30.5479Z" fill="#3F1F78"/>
                        <path d="M82 30.5548H81V31.5548H82V30.5548Z" fill="#3F1F78"/>
                        <path d="M83 30.5616H82V31.5616H83V30.5616Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M85 30.5753H84V31.5753H85V30.5753Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M86 30.5822H85V31.5822H86V30.5822Z" fill="#3F1F78"/>
                        <path d="M87 30.589H86V31.589H87V30.589Z" fill="#3F1F78"/>
                        <path d="M88 30.5959H87V31.5959H88V30.5959Z" fill="#3F1F78"/>
                        <path d="M89 30.6027H88V31.6027H89V30.6027Z" fill="#3F1F78"/>
                        <path d="M90 30.6096H89V31.6096H90V30.6096Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M91 30.6164H90V31.6164H91V30.6164Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M92 30.6233H91V31.6233H92V30.6233Z" fill="#3F1F78"/>
                        <path d="M93 30.6301H92V31.6301H93V30.6301Z" fill="#3F1F78"/>
                        <path d="M94 30.637H93V31.637H94V30.637Z" fill="#3F1F78"/>
                        <path d="M95 30.6438H94V31.6438H95V30.6438Z" fill="#3F1F78"/>
                        <path d="M96 30.6507H95V31.6507H96V30.6507Z" fill="#3F1F78"/>
                        <path d="M97 30.6575H96V31.6575H97V30.6575Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M100 30.6781H99V31.6781H100V30.6781Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M101 30.6849H100V31.6849H101V30.6849Z" fill="#3F1F78"/>
                        <path d="M102 30.6918H101V31.6918H102V30.6918Z" fill="#3F1F78"/>
                        <path d="M103 30.6986H102V31.6986H103V30.6986Z" fill="#3F1F78"/>
                        <path d="M104 30.7055H103V31.7055H104V30.7055Z" fill="#3F1F78"/>
                        <path d="M105 30.7123H104V31.7123H105V30.7123Z" fill="#3F1F78"/>
                        <path d="M106 30.7192H105V31.7192H106V30.7192Z" fill="#3F1F78"/>
                        <path d="M107 30.726H106V31.726H107V30.726Z" fill="#3F1F78"/>
                        <path d="M108 30.7329H107V31.7329H108V30.7329Z" fill="#3F1F78"/>
                        <path d="M109 30.7397H108V31.7397H109V30.7397Z" fill="#3F1F78"/>
                        <path d="M110 30.7466H109V31.7466H110V30.7466Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M112 30.7603H111V31.7603H112V30.7603Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M113 30.7671H112V31.7671H113V30.7671Z" fill="#3F1F78"/>
                        <path d="M114 30.774H113V31.774H114V30.774Z" fill="#3F1F78"/>
                        <path d="M115 30.7808H114V31.7808H115V30.7808Z" fill="#3F1F78"/>
                        <path d="M116 30.7877H115V31.7877H116V30.7877Z" fill="#3F1F78"/>
                        <path d="M117 30.7945H116V31.7945H117V30.7945Z" fill="#3F1F78"/>
                        <path d="M118 30.8014H117V31.8014H118V30.8014Z" fill="#3F1F78"/>
                        <path d="M119 30.8082H118V31.8082H119V30.8082Z" fill="#3F1F78"/>
                        <path d="M120 30.8151H119V31.8151H120V30.8151Z" fill="#3F1F78"/>
                        <path d="M121 30.8219H120V31.8219H121V30.8219Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M122 30.8288H121V31.8288H122V30.8288Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M124 30.8425H123V31.8425H124V30.8425Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M125 30.8493H124V31.8493H125V30.8493Z" fill="#3F1F78"/>
                        <path d="M126 30.8562H125V31.8562H126V30.8562Z" fill="#3F1F78"/>
                        <path d="M127 30.863H126V31.863H127V30.863Z" fill="#3F1F78"/>
                        <path d="M128 30.8699H127V31.8699H128V30.8699Z" fill="#3F1F78"/>
                        <path d="M129 30.8767H128V31.8767H129V30.8767Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M131 30.8904H130V31.8904H131V30.8904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M132 30.8973H131V31.8973H132V30.8973Z" fill="#3F1F78"/>
                        <path d="M133 30.9041H132V31.9041H133V30.9041Z" fill="#3F1F78"/>
                        <path d="M134 30.911H133V31.911H134V30.911Z" fill="#3F1F78"/>
                        <path d="M135 30.9178H134V31.9178H135V30.9178Z" fill="#3F1F78"/>
                        <path d="M136 30.9247H135V31.9247H136V30.9247Z" fill="#3F1F78"/>
                        <path d="M137 30.9315H136V31.9315H137V30.9315Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M21 31.137H20V32.137H21V31.137Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M22 31.1438H21V32.1438H22V31.1438Z" fill="#3F1F78"/>
                        <path d="M23 31.1507H22V32.1507H23V31.1507Z" fill="#3F1F78"/>
                        <path d="M24 31.1575H23V32.1575H24V31.1575Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M29 31.1918H28V32.1918H29V31.1918Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M30 31.1986H29V32.1986H30V31.1986Z" fill="#3F1F78"/>
                        <path d="M31 31.2055H30V32.2055H31V31.2055Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M32 31.2123H31V32.2123H32V31.2123Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M38 31.2534H37V32.2534H38V31.2534Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M39 31.2603H38V32.2603H39V31.2603Z" fill="#3F1F78"/>
                        <path d="M40 31.2671H39V32.2671H40V31.2671Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M45 31.3014H44V32.3014H45V31.3014Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M46 31.3082H45V32.3082H46V31.3082Z" fill="#3F1F78"/>
                        <path d="M47 31.3151H46V32.3151H47V31.3151Z" fill="#3F1F78"/>
                        <path d="M48 31.3219H47V32.3219H48V31.3219Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M49 31.3288H48V32.3288H49V31.3288Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M69 31.4658H68V32.4658H69V31.4658Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M70 31.4726H69V32.4726H70V31.4726Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M71 31.4795H70V32.4795H71V31.4795Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M72 31.4863H71V32.4863H72V31.4863Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M73 31.4932H72V32.4931H73V31.4932Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M74 31.5H73V32.5H74V31.5Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M76 31.5137H75V32.5137H76V31.5137Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M77 31.5205H76V32.5205H77V31.5205Z" fill="#3F1F78"/>
                        <path d="M78 31.5274H77V32.5274H78V31.5274Z" fill="#3F1F78"/>
                        <path d="M79 31.5342H78V32.5342H79V31.5342Z" fill="#3F1F78"/>
                        <path d="M80 31.5411H79V32.5411H80V31.5411Z" fill="#3F1F78"/>
                        <path d="M81 31.5479H80V32.5479H81V31.5479Z" fill="#3F1F78"/>
                        <path d="M82 31.5548H81V32.5548H82V31.5548Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M84 31.5685H83V32.5685H84V31.5685Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M85 31.5753H84V32.5753H85V31.5753Z" fill="#3F1F78"/>
                        <path d="M86 31.5822H85V32.5822H86V31.5822Z" fill="#3F1F78"/>
                        <path d="M87 31.589H86V32.589H87V31.589Z" fill="#3F1F78"/>
                        <path d="M88 31.5959H87V32.5959H88V31.5959Z" fill="#3F1F78"/>
                        <path d="M89 31.6027H88V32.6027H89V31.6027Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M90 31.6096H89V32.6096H90V31.6096Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M91 31.6164H90V32.6164H91V31.6164Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M92 31.6233H91V32.6233H92V31.6233Z" fill="#3F1F78"/>
                        <path d="M93 31.6301H92V32.6301H93V31.6301Z" fill="#3F1F78"/>
                        <path d="M94 31.637H93V32.637H94V31.637Z" fill="#3F1F78"/>
                        <path d="M95 31.6438H94V32.6438H95V31.6438Z" fill="#3F1F78"/>
                        <path d="M96 31.6507H95V32.6507H96V31.6507Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M100 31.6781H99V32.6781H100V31.6781Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M101 31.6849H100V32.6849H101V31.6849Z" fill="#3F1F78"/>
                        <path d="M102 31.6918H101V32.6918H102V31.6918Z" fill="#3F1F78"/>
                        <path d="M103 31.6986H102V32.6986H103V31.6986Z" fill="#3F1F78"/>
                        <path d="M104 31.7055H103V32.7055H104V31.7055Z" fill="#3F1F78"/>
                        <path d="M105 31.7123H104V32.7123H105V31.7123Z" fill="#3F1F78"/>
                        <path d="M106 31.7192H105V32.7192H106V31.7192Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M107 31.726H106V32.726H107V31.726Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M108 31.7329H107V32.7329H108V31.7329Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M109 31.7397H108V32.7397H109V31.7397Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M110 31.7466H109V32.7466H110V31.7466Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M111 31.7534H110V32.7534H111V31.7534Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M112 31.7603H111V32.7603H112V31.7603Z" fill="#3F1F78"/>
                        <path d="M113 31.7671H112V32.7671H113V31.7671Z" fill="#3F1F78"/>
                        <path d="M114 31.774H113V32.774H114V31.774Z" fill="#3F1F78"/>
                        <path d="M115 31.7808H114V32.7808H115V31.7808Z" fill="#3F1F78"/>
                        <path d="M116 31.7877H115V32.7877H116V31.7877Z" fill="#3F1F78"/>
                        <path d="M117 31.7945H116V32.7945H117V31.7945Z" fill="#3F1F78"/>
                        <path d="M118 31.8014H117V32.8014H118V31.8014Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M119 31.8082H118V32.8082H119V31.8082Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M120 31.8151H119V32.8151H120V31.8151Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M121 31.8219H120V32.8219H121V31.8219Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M124 31.8425H123V32.8425H124V31.8425Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M125 31.8493H124V32.8493H125V31.8493Z" fill="#3F1F78"/>
                        <path d="M126 31.8562H125V32.8562H126V31.8562Z" fill="#3F1F78"/>
                        <path d="M127 31.863H126V32.863H127V31.863Z" fill="#3F1F78"/>
                        <path d="M128 31.8699H127V32.8699H128V31.8699Z" fill="#3F1F78"/>
                        <path d="M129 31.8767H128V32.8767H129V31.8767Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M131 31.8904H130V32.8904H131V31.8904Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M132 31.8973H131V32.8973H132V31.8973Z" fill="#3F1F78"/>
                        <path d="M133 31.9041H132V32.9041H133V31.9041Z" fill="#3F1F78"/>
                        <path d="M134 31.911H133V32.911H134V31.911Z" fill="#3F1F78"/>
                        <path d="M135 31.9178H134V32.9178H135V31.9178Z" fill="#3F1F78"/>
                        <path d="M136 31.9247H135V32.9247H136V31.9247Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M21 32.137H20V33.137H21V32.137Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M22 32.1438H21V33.1438H22V32.1438Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M23 32.1507H22V33.1507H23V32.1507Z" fill="#3F1F78"/>
                        <path d="M24 32.1575H23V33.1575H24V32.1575Z" fill="#3F1F78"/>
                        <path d="M25 32.1644H24V33.1644H25V32.1644Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M29 32.1918H28V33.1918H29V32.1918Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M30 32.1986H29V33.1986H30V32.1986Z" fill="#3F1F78"/>
                        <path d="M31 32.2055H30V33.2055H31V32.2055Z" fill="#3F1F78"/>
                        <path d="M32 32.2123H31V33.2123H32V32.2123Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M37 32.2466H36V33.2466H37V32.2466Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M38 32.2534H37V33.2534H38V32.2534Z" fill="#3F1F78"/>
                        <path d="M39 32.2603H38V33.2603H39V32.2603Z" fill="#3F1F78"/>
                        <path d="M40 32.2671H39V33.2671H40V32.2671Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M44 32.2945H43V33.2945H44V32.2945Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M45 32.3014H44V33.3014H45V32.3014Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M46 32.3082H45V33.3082H46V32.3082Z" fill="#3F1F78"/>
                        <path d="M47 32.3151H46V33.3151H47V32.3151Z" fill="#3F1F78"/>
                        <path d="M48 32.3219H47V33.3219H48V32.3219Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M75 32.5069H74V33.5069H75V32.5069Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M76 32.5137H75V33.5137H76V32.5137Z" fill="#3F1F78"/>
                        <path d="M77 32.5205H76V33.5205H77V32.5205Z" fill="#3F1F78"/>
                        <path d="M78 32.5274H77V33.5274H78V32.5274Z" fill="#3F1F78"/>
                        <path d="M79 32.5342H78V33.5342H79V32.5342Z" fill="#3F1F78"/>
                        <path d="M80 32.5411H79V33.5411H80V32.5411Z" fill="#3F1F78"/>
                        <path d="M81 32.5479H80V33.5479H81V32.5479Z" fill="#3F1F78"/>
                        <path d="M82 32.5548H81V33.5548H82V32.5548Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M84 32.5685H83V33.5685H84V32.5685Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M85 32.5753H84V33.5753H85V32.5753Z" fill="#3F1F78"/>
                        <path d="M86 32.5822H85V33.5822H86V32.5822Z" fill="#3F1F78"/>
                        <path d="M87 32.589H86V33.589H87V32.589Z" fill="#3F1F78"/>
                        <path d="M88 32.5959H87V33.5959H88V32.5959Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M91 32.6164H90V33.6164H91V32.6164Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M92 32.6233H91V33.6233H92V32.6233Z" fill="#3F1F78"/>
                        <path d="M93 32.6301H92V33.6301H93V32.6301Z" fill="#3F1F78"/>
                        <path d="M94 32.637H93V33.637H94V32.637Z" fill="#3F1F78"/>
                        <path d="M95 32.6438H94V33.6438H95V32.6438Z" fill="#3F1F78"/>
                        <path d="M96 32.6507H95V33.6507H96V32.6507Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M101 32.6849H100V33.6849H101V32.6849Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M102 32.6918H101V33.6918H102V32.6918Z" fill="#3F1F78"/>
                        <path d="M103 32.6986H102V33.6986H103V32.6986Z" fill="#3F1F78"/>
                        <path d="M104 32.7055H103V33.7055H104V32.7055Z" fill="#3F1F78"/>
                        <path d="M105 32.7123H104V33.7123H105V32.7123Z" fill="#3F1F78"/>
                        <path d="M106 32.7192H105V33.7192H106V32.7192Z" fill="#3F1F78"/>
                        <path d="M107 32.726H106V33.726H107V32.726Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M111 32.7534H110V33.7534H111V32.7534Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M112 32.7603H111V33.7603H112V32.7603Z" fill="#3F1F78"/>
                        <path d="M113 32.7671H112V33.7671H113V32.7671Z" fill="#3F1F78"/>
                        <path d="M114 32.774H113V33.774H114V32.774Z" fill="#3F1F78"/>
                        <path d="M115 32.7808H114V33.7808H115V32.7808Z" fill="#3F1F78"/>
                        <path d="M116 32.7877H115V33.7877H116V32.7877Z" fill="#3F1F78"/>
                        <path d="M117 32.7945H116V33.7945H117V32.7945Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M124 32.8425H123V33.8425H124V32.8425Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M125 32.8493H124V33.8493H125V32.8493Z" fill="#3F1F78"/>
                        <path d="M126 32.8562H125V33.8562H126V32.8562Z" fill="#3F1F78"/>
                        <path d="M127 32.863H126V33.863H127V32.863Z" fill="#3F1F78"/>
                        <path d="M128 32.8699H127V33.8699H128V32.8699Z" fill="#3F1F78"/>
                        <path d="M129 32.8767H128V33.8767H129V32.8767Z" fill="#412077" fill-opacity="0.309804"/>
                        <path d="M130 32.8836H129V33.8836H130V32.8836Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M131 32.8904H130V33.8904H131V32.8904Z" fill="#3F1F78"/>
                        <path d="M132 32.8973H131V33.8973H132V32.8973Z" fill="#3F1F78"/>
                        <path d="M133 32.9041H132V33.9041H133V32.9041Z" fill="#3F1F78"/>
                        <path d="M134 32.911H133V33.911H134V32.911Z" fill="#3F1F78"/>
                        <path d="M135 32.9178H134V33.9178H135V32.9178Z" fill="#3F1F78"/>
                        <path d="M136 32.9247H135V33.9247H136V32.9247Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M22 33.1438H21V34.1438H22V33.1438Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M23 33.1507H22V34.1507H23V33.1507Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M24 33.1575H23V34.1575H24V33.1575Z" fill="#3F1F78"/>
                        <path d="M25 33.1644H24V34.1644H25V33.1644Z" fill="#3F1F78"/>
                        <path d="M26 33.1712H25V34.1712H26V33.1712Z" fill="#3E2079" fill-opacity="0.372549"/>
                        <path d="M30 33.1986H29V34.1986H30V33.1986Z" fill="#401E78" fill-opacity="0.623529"/>
                        <path d="M31 33.2055H30V34.2055H31V33.2055Z" fill="#3F1F78"/>
                        <path d="M32 33.2123H31V34.2123H32V33.2123Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M33 33.2192H32V34.2192H33V33.2192Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M37 33.2466H36V34.2466H37V33.2466Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M38 33.2534H37V34.2534H38V33.2534Z" fill="#3F1F78"/>
                        <path d="M39 33.2603H38V34.2603H39V33.2603Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M40 33.2671H39V34.2671H40V33.2671Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M43 33.2877H42V34.2877H43V33.2877Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M44 33.2945H43V34.2945H44V33.2945Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M45 33.3014H44V34.3014H45V33.3014Z" fill="#3F1F78"/>
                        <path d="M46 33.3082H45V34.3082H46V33.3082Z" fill="#3F1F78"/>
                        <path d="M47 33.3151H46V34.3151H47V33.3151Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M74 33.5H73V34.5H74V33.5Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M75 33.5069H74V34.5069H75V33.5069Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M76 33.5137H75V34.5137H76V33.5137Z" fill="#3F1F78"/>
                        <path d="M77 33.5205H76V34.5205H77V33.5205Z" fill="#3F1F78"/>
                        <path d="M78 33.5274H77V34.5274H78V33.5274Z" fill="#3F1F78"/>
                        <path d="M79 33.5342H78V34.5342H79V33.5342Z" fill="#3F1F78"/>
                        <path d="M80 33.5411H79V34.5411H80V33.5411Z" fill="#3F1F78"/>
                        <path d="M81 33.5479H80V34.5479H81V33.5479Z" fill="#3F1F78"/>
                        <path d="M82 33.5548H81V34.5548H82V33.5548Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M83 33.5616H82V34.5616H83V33.5616Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M84 33.5685H83V34.5685H84V33.5685Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M85 33.5753H84V34.5753H85V33.5753Z" fill="#3F1F78"/>
                        <path d="M86 33.5822H85V34.5822H86V33.5822Z" fill="#3F1F78"/>
                        <path d="M87 33.589H86V34.589H87V33.589Z" fill="#3F1F78"/>
                        <path d="M88 33.5959H87V34.5959H88V33.5959Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M90 33.6096H89V34.6096H90V33.6096Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M91 33.6164H90V34.6164H91V33.6164Z" fill="#3F1F78"/>
                        <path d="M92 33.6233H91V34.6233H92V33.6233Z" fill="#3F1F78"/>
                        <path d="M93 33.6301H92V34.6301H93V33.6301Z" fill="#3F1F78"/>
                        <path d="M94 33.637H93V34.637H94V33.637Z" fill="#3F1F78"/>
                        <path d="M95 33.6438H94V34.6438H95V33.6438Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M101 33.6849H100V34.6849H101V33.6849Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M102 33.6918H101V34.6918H102V33.6918Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M103 33.6986H102V34.6986H103V33.6986Z" fill="#3F1F78"/>
                        <path d="M104 33.7055H103V34.7055H104V33.7055Z" fill="#3F1F78"/>
                        <path d="M105 33.7123H104V34.7123H105V33.7123Z" fill="#3F1F78"/>
                        <path d="M106 33.7192H105V34.7192H106V33.7192Z" fill="#3F1F78"/>
                        <path d="M107 33.726H106V34.726H107V33.726Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M108 33.7329H107V34.7329H108V33.7329Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M111 33.7534H110V34.7534H111V33.7534Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M112 33.7603H111V34.7603H112V33.7603Z" fill="#3F1F78"/>
                        <path d="M113 33.7671H112V34.7671H113V33.7671Z" fill="#3F1F78"/>
                        <path d="M114 33.774H113V34.774H114V33.774Z" fill="#3F1F78"/>
                        <path d="M115 33.7808H114V34.7808H115V33.7808Z" fill="#3F1F78"/>
                        <path d="M116 33.7877H115V34.7877H116V33.7877Z" fill="#3F1F78"/>
                        <path d="M117 33.7945H116V34.7945H117V33.7945Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M124 33.8425H123V34.8425H124V33.8425Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M125 33.8493H124V34.8493H125V33.8493Z" fill="#3F1F78"/>
                        <path d="M126 33.8562H125V34.8562H126V33.8562Z" fill="#3F1F78"/>
                        <path d="M127 33.863H126V34.863H127V33.863Z" fill="#3F1F78"/>
                        <path d="M128 33.8699H127V34.8699H128V33.8699Z" fill="#3F1F78"/>
                        <path d="M129 33.8767H128V34.8767H129V33.8767Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M130 33.8836H129V34.8836H130V33.8836Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M131 33.8904H130V34.8904H131V33.8904Z" fill="#3F1F78"/>
                        <path d="M132 33.8973H131V34.8973H132V33.8973Z" fill="#3F1F78"/>
                        <path d="M133 33.9041H132V34.9041H133V33.9041Z" fill="#3F1F78"/>
                        <path d="M134 33.911H133V34.911H134V33.911Z" fill="#3F1F78"/>
                        <path d="M135 33.9178H134V34.9178H135V33.9178Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M136 33.9247H135V34.9247H136V33.9247Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M23 34.1507H22V35.1507H23V34.1507Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M24 34.1575H23V35.1575H24V34.1575Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M25 34.1644H24V35.1644H25V34.1644Z" fill="#3F1F78"/>
                        <path d="M26 34.1712H25V35.1712H26V34.1712Z" fill="#3F1F78"/>
                        <path d="M27 34.1781H26V35.1781H27V34.1781Z" fill="#3E2079" fill-opacity="0.372549"/>
                        <path d="M30 34.1986H29V35.1986H30V34.1986Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M31 34.2055H30V35.2055H31V34.2055Z" fill="#3F1F78"/>
                        <path d="M32 34.2123H31V35.2123H32V34.2123Z" fill="#3F1F78"/>
                        <path d="M33 34.2192H32V35.2192H33V34.2192Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M36 34.2397H35V35.2397H36V34.2397Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M37 34.2466H36V35.2466H37V34.2466Z" fill="#3F1F78"/>
                        <path d="M38 34.2534H37V35.2534H38V34.2534Z" fill="#3F1F78"/>
                        <path d="M39 34.2603H38V35.2603H39V34.2603Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M42 34.2808H41V35.2808H42V34.2808Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M43 34.2877H42V35.2877H43V34.2877Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M44 34.2945H43V35.2945H44V34.2945Z" fill="#3F1F78"/>
                        <path d="M45 34.3014H44V35.3014H45V34.3014Z" fill="#3F1F78"/>
                        <path d="M46 34.3082H45V35.3082H46V34.3082Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M69 34.4658H68V35.4658H69V34.4658Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M70 34.4726H69V35.4726H70V34.4726Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M71 34.4795H70V35.4795H71V34.4795Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M72 34.4863H71V35.4863H72V34.4863Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M73 34.4931H72V35.4931H73V34.4931Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M74 34.5H73V35.5H74V34.5Z" fill="#3F1F78"/>
                        <path d="M75 34.5069H74V35.5069H75V34.5069Z" fill="#3F1F78"/>
                        <path d="M76 34.5137H75V35.5137H76V34.5137Z" fill="#3F1F78"/>
                        <path d="M77 34.5205H76V35.5205H77V34.5205Z" fill="#3F1F78"/>
                        <path d="M78 34.5274H77V35.5274H78V34.5274Z" fill="#3F1F78"/>
                        <path d="M79 34.5342H78V35.5342H79V34.5342Z" fill="#3F1F78"/>
                        <path d="M80 34.5411H79V35.5411H80V34.5411Z" fill="#3F1F78"/>
                        <path d="M81 34.5479H80V35.5479H81V34.5479Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M83 34.5616H82V35.5616H83V34.5616Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M84 34.5685H83V35.5685H84V34.5685Z" fill="#3F1F78"/>
                        <path d="M85 34.5753H84V35.5753H85V34.5753Z" fill="#3F1F78"/>
                        <path d="M86 34.5822H85V35.5822H86V34.5822Z" fill="#3F1F78"/>
                        <path d="M87 34.589H86V35.589H87V34.589Z" fill="#3F1F78"/>
                        <path d="M89 34.6027H88V35.6027H89V34.6027Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M90 34.6096H89V35.6096H90V34.6096Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M91 34.6164H90V35.6164H91V34.6164Z" fill="#3F1F78"/>
                        <path d="M92 34.6233H91V35.6233H92V34.6233Z" fill="#3F1F78"/>
                        <path d="M93 34.6301H92V35.6301H93V34.6301Z" fill="#3F1F78"/>
                        <path d="M94 34.637H93V35.637H94V34.637Z" fill="#3F1F78"/>
                        <path d="M95 34.6438H94V35.6438H95V34.6438Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M97 34.6575H96V35.6575H97V34.6575Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M98 34.6644H97V35.6644H98V34.6644Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M99 34.6712H98V35.6712H99V34.6712Z" fill="#3F1F78"/>
                        <path d="M100 34.6781H99V35.6781H100V34.6781Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M101 34.6849H100V35.6849H101V34.6849Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M102 34.6918H101V35.6918H102V34.6918Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M103 34.6986H102V35.6986H103V34.6986Z" fill="#3F1F78"/>
                        <path d="M104 34.7055H103V35.7055H104V34.7055Z" fill="#3F1F78"/>
                        <path d="M105 34.7123H104V35.7123H105V34.7123Z" fill="#3F1F78"/>
                        <path d="M106 34.7192H105V35.7192H106V34.7192Z" fill="#3F1F78"/>
                        <path d="M107 34.726H106V35.726H107V34.726Z" fill="#3F1F78"/>
                        <path d="M108 34.7329H107V35.7329H108V34.7329Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M111 34.7534H110V35.7534H111V34.7534Z" fill="#3F1F78"/>
                        <path d="M112 34.7603H111V35.7603H112V34.7603Z" fill="#3F1F78"/>
                        <path d="M113 34.7671H112V35.7671H113V34.7671Z" fill="#3F1F78"/>
                        <path d="M114 34.774H113V35.774H114V34.774Z" fill="#3F1F78"/>
                        <path d="M115 34.7808H114V35.7808H115V34.7808Z" fill="#3F1F78"/>
                        <path d="M116 34.7877H115V35.7877H116V34.7877Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M118 34.8014H117V35.8014H118V34.8014Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M119 34.8082H118V35.8082H119V34.8082Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M120 34.8151H119V35.8151H120V34.8151Z" fill="#3F1F78"/>
                        <path d="M121 34.8219H120V35.8219H121V34.8219Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M122 34.8288H121V35.8288H122V34.8288Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M124 34.8425H123V35.8425H124V34.8425Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M125 34.8493H124V35.8493H125V34.8493Z" fill="#3F1F78"/>
                        <path d="M126 34.8562H125V35.8562H126V34.8562Z" fill="#3F1F78"/>
                        <path d="M127 34.863H126V35.863H127V34.863Z" fill="#3F1F78"/>
                        <path d="M128 34.8699H127V35.8699H128V34.8699Z" fill="#3F1F78"/>
                        <path d="M129 34.8767H128V35.8767H129V34.8767Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M130 34.8836H129V35.8836H130V34.8836Z" fill="#3F1F78"/>
                        <path d="M131 34.8904H130V35.8904H131V34.8904Z" fill="#3F1F78"/>
                        <path d="M132 34.8973H131V35.8973H132V34.8973Z" fill="#3F1F78"/>
                        <path d="M133 34.9041H132V35.9041H133V34.9041Z" fill="#3F1F78"/>
                        <path d="M134 34.911H133V35.911H134V34.911Z" fill="#3F1F78"/>
                        <path d="M135 34.9178H134V35.9178H135V34.9178Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M10 35.0616H9V36.0616H10V35.0616Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M11 35.0685H10V36.0685H11V35.0685Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M12 35.0753H11V36.0753H12V35.0753Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M13 35.0822H12V36.0822H13V35.0822Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M14 35.089H13V36.089H14V35.089Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M15 35.0959H14V36.0959H15V35.0959Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M16 35.1027H15V36.1027H16V35.1027Z" fill="#3F1F78"/>
                        <path d="M17 35.1096H16V36.1096H17V35.1096Z" fill="#3F1F78"/>
                        <path d="M18 35.1164H17V36.1164H18V35.1164Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M24 35.1575H23V36.1575H24V35.1575Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M25 35.1644H24V36.1644H25V35.1644Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M26 35.1712H25V36.1712H26V35.1712Z" fill="#3F1F78"/>
                        <path d="M27 35.1781H26V36.1781H27V35.1781Z" fill="#3F1F78"/>
                        <path d="M28 35.1849H27V36.1849H28V35.1849Z" fill="#3E2079" fill-opacity="0.372549"/>
                        <path d="M31 35.2055H30V36.2055H31V35.2055Z" fill="#401E78" fill-opacity="0.623529"/>
                        <path d="M32 35.2123H31V36.2123H32V35.2123Z" fill="#3F1F78"/>
                        <path d="M33 35.2192H32V36.2192H33V35.2192Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M34 35.226H33V36.226H34V35.226Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M36 35.2397H35V36.2397H36V35.2397Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M37 35.2466H36V36.2466H37V35.2466Z" fill="#3F1F78"/>
                        <path d="M38 35.2534H37V36.2534H38V35.2534Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M39 35.2603H38V36.2603H39V35.2603Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M41 35.274H40V36.274H41V35.274Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M42 35.2808H41V36.2808H42V35.2808Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M43 35.2877H42V36.2877H43V35.2877Z" fill="#3F1F78"/>
                        <path d="M44 35.2945H43V36.2945H44V35.2945Z" fill="#3F1F78"/>
                        <path d="M45 35.3014H44V36.3014H45V35.3014Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M68 35.4589H67V36.4589H68V35.4589Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M69 35.4658H68V36.4658H69V35.4658Z" fill="#3F1F78"/>
                        <path d="M70 35.4726H69V36.4726H70V35.4726Z" fill="#3F1F78"/>
                        <path d="M71 35.4795H70V36.4795H71V35.4795Z" fill="#3F1F78"/>
                        <path d="M72 35.4863H71V36.4863H72V35.4863Z" fill="#3F1F78"/>
                        <path d="M73 35.4931H72V36.4931H73V35.4931Z" fill="#3F1F78"/>
                        <path d="M74 35.5H73V36.5H74V35.5Z" fill="#3F1F78"/>
                        <path d="M75 35.5069H74V36.5069H75V35.5069Z" fill="#3F1F78"/>
                        <path d="M76 35.5137H75V36.5137H76V35.5137Z" fill="#3F1F78"/>
                        <path d="M77 35.5205H76V36.5205H77V35.5205Z" fill="#3F1F78"/>
                        <path d="M78 35.5274H77V36.5274H78V35.5274Z" fill="#3F1F78"/>
                        <path d="M79 35.5342H78V36.5342H79V35.5342Z" fill="#3F1F78"/>
                        <path d="M80 35.5411H79V36.5411H80V35.5411Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M81 35.5479H80V36.5479H81V35.5479Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M83 35.5616H82V36.5616H83V35.5616Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M84 35.5685H83V36.5685H84V35.5685Z" fill="#3F1F78"/>
                        <path d="M85 35.5753H84V36.5753H85V35.5753Z" fill="#3F1F78"/>
                        <path d="M86 35.5822H85V36.5822H86V35.5822Z" fill="#3F1F78"/>
                        <path d="M87 35.589H86V36.589H87V35.589Z" fill="#3F1F78"/>
                        <path d="M88 35.5959H87V36.5959H88V35.5959Z" fill="#402077" fill-opacity="0.686275"/>
                        <path d="M89 35.6027H88V36.6027H89V35.6027Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M90 35.6096H89V36.6096H90V35.6096Z" fill="#3F1F78"/>
                        <path d="M91 35.6164H90V36.6164H91V35.6164Z" fill="#3F1F78"/>
                        <path d="M92 35.6233H91V36.6233H92V35.6233Z" fill="#3F1F78"/>
                        <path d="M93 35.6301H92V36.6301H93V35.6301Z" fill="#3F1F78"/>
                        <path d="M94 35.637H93V36.637H94V35.637Z" fill="#3F1F78"/>
                        <path d="M95 35.6438H94V36.6438H95V35.6438Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M96 35.6507H95V36.6507H96V35.6507Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M97 35.6575H96V36.6575H97V35.6575Z" fill="#3F1F78"/>
                        <path d="M98 35.6644H97V36.6644H98V35.6644Z" fill="#3F1F78"/>
                        <path d="M99 35.6712H98V36.6712H99V35.6712Z" fill="#3F1F78"/>
                        <path d="M100 35.6781H99V36.6781H100V35.6781Z" fill="#3F1F78"/>
                        <path d="M101 35.6849H100V36.6849H101V35.6849Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M102 35.6918H101V36.6918H102V35.6918Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M103 35.6986H102V36.6986H103V35.6986Z" fill="#3F1F78"/>
                        <path d="M104 35.7055H103V36.7055H104V35.7055Z" fill="#3F1F78"/>
                        <path d="M105 35.7123H104V36.7123H105V35.7123Z" fill="#3F1F78"/>
                        <path d="M106 35.7192H105V36.7192H106V35.7192Z" fill="#3F1F78"/>
                        <path d="M107 35.726H106V36.726H107V35.726Z" fill="#3F1F78"/>
                        <path d="M108 35.7329H107V36.7329H108V35.7329Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M111 35.7534H110V36.7534H111V35.7534Z" fill="#3F1F78"/>
                        <path d="M112 35.7603H111V36.7603H112V35.7603Z" fill="#3F1F78"/>
                        <path d="M113 35.7671H112V36.7671H113V35.7671Z" fill="#3F1F78"/>
                        <path d="M114 35.774H113V36.774H114V35.774Z" fill="#3F1F78"/>
                        <path d="M115 35.7808H114V36.7808H115V35.7808Z" fill="#3F1F78"/>
                        <path d="M116 35.7877H115V36.7877H116V35.7877Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M117 35.7945H116V36.7945H117V35.7945Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M118 35.8014H117V36.8014H118V35.8014Z" fill="#3F1F78"/>
                        <path d="M119 35.8082H118V36.8082H119V35.8082Z" fill="#3F1F78"/>
                        <path d="M120 35.8151H119V36.8151H120V35.8151Z" fill="#3F1F78"/>
                        <path d="M121 35.8219H120V36.8219H121V35.8219Z" fill="#3F1F78"/>
                        <path d="M122 35.8288H121V36.8288H122V35.8288Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M124 35.8425H123V36.8425H124V35.8425Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M125 35.8493H124V36.8493H125V35.8493Z" fill="#3F1F78"/>
                        <path d="M126 35.8562H125V36.8562H126V35.8562Z" fill="#3F1F78"/>
                        <path d="M127 35.863H126V36.863H127V35.863Z" fill="#3F1F78"/>
                        <path d="M128 35.8699H127V36.8699H128V35.8699Z" fill="#3F1F78"/>
                        <path d="M129 35.8767H128V36.8767H129V35.8767Z" fill="#3F1F78"/>
                        <path d="M130 35.8836H129V36.8836H130V35.8836Z" fill="#3F1F78"/>
                        <path d="M131 35.8904H130V36.8904H131V35.8904Z" fill="#3F1F78"/>
                        <path d="M132 35.8973H131V36.8973H132V35.8973Z" fill="#3F1F78"/>
                        <path d="M133 35.9041H132V36.9041H133V35.9041Z" fill="#3F1F78"/>
                        <path d="M134 35.911H133V36.911H134V35.911Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M7 36.0411H6V37.0411H7V36.0411Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M8 36.0479H7V37.0479H8V36.0479Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M9 36.0548H8V37.0548H9V36.0548Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M10 36.0616H9V37.0616H10V36.0616Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M11 36.0685H10V37.0685H11V36.0685Z" fill="#3F1F78"/>
                        <path d="M12 36.0753H11V37.0753H12V36.0753Z" fill="#3F1F78"/>
                        <path d="M13 36.0822H12V37.0822H13V36.0822Z" fill="#3F1F78"/>
                        <path d="M14 36.089H13V37.089H14V36.089Z" fill="#3F1F78"/>
                        <path d="M15 36.0959H14V37.0959H15V36.0959Z" fill="#3F1F78"/>
                        <path d="M16 36.1027H15V37.1027H16V36.1027Z" fill="#3F1F78"/>
                        <path d="M17 36.1096H16V37.1096H17V36.1096Z" fill="#3F1F78"/>
                        <path d="M18 36.1164H17V37.1164H18V36.1164Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M25 36.1644H24V37.1644H25V36.1644Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M26 36.1712H25V37.1712H26V36.1712Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M27 36.1781H26V37.1781H27V36.1781Z" fill="#3F1F78"/>
                        <path d="M28 36.1849H27V37.1849H28V36.1849Z" fill="#3F1F78"/>
                        <path d="M29 36.1918H28V37.1918H29V36.1918Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M31 36.2055H30V37.2055H31V36.2055Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M32 36.2123H31V37.2123H32V36.2123Z" fill="#3F1F78"/>
                        <path d="M33 36.2192H32V37.2192H33V36.2192Z" fill="#3F1F78"/>
                        <path d="M34 36.226H33V37.226H34V36.226Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M35 36.2329H34V37.2329H35V36.2329Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M36 36.2397H35V37.2397H36V36.2397Z" fill="#3F1F78"/>
                        <path d="M37 36.2466H36V37.2466H37V36.2466Z" fill="#3F1F78"/>
                        <path d="M38 36.2534H37V37.2534H38V36.2534Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M40 36.2671H39V37.2671H40V36.2671Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M41 36.274H40V37.274H41V36.274Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M42 36.2808H41V37.2808H42V36.2808Z" fill="#3F1F78"/>
                        <path d="M43 36.2877H42V37.2877H43V36.2877Z" fill="#3F1F78"/>
                        <path d="M44 36.2945H43V37.2945H44V36.2945Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M68 36.4589H67V37.4589H68V36.4589Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M69 36.4658H68V37.4658H69V36.4658Z" fill="#3F1F78"/>
                        <path d="M70 36.4726H69V37.4726H70V36.4726Z" fill="#3F1F78"/>
                        <path d="M71 36.4795H70V37.4795H71V36.4795Z" fill="#3F1F78"/>
                        <path d="M72 36.4863H71V37.4863H72V36.4863Z" fill="#3F1F78"/>
                        <path d="M73 36.4931H72V37.4931H73V36.4931Z" fill="#3F1F78"/>
                        <path d="M74 36.5H73V37.5H74V36.5Z" fill="#3F1F78"/>
                        <path d="M75 36.5069H74V37.5069H75V36.5069Z" fill="#3F1F78"/>
                        <path d="M76 36.5137H75V37.5137H76V36.5137Z" fill="#3F1F78"/>
                        <path d="M77 36.5205H76V37.5205H77V36.5205Z" fill="#3F1F78"/>
                        <path d="M78 36.5274H77V37.5274H78V36.5274Z" fill="#3F1F78"/>
                        <path d="M79 36.5342H78V37.5342H79V36.5342Z" fill="#3F1F78"/>
                        <path d="M80 36.5411H79V37.5411H80V36.5411Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M83 36.5616H82V37.5616H83V36.5616Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M84 36.5685H83V37.5685H84V36.5685Z" fill="#3F1F78"/>
                        <path d="M85 36.5753H84V37.5753H85V36.5753Z" fill="#3F1F78"/>
                        <path d="M86 36.5822H85V37.5822H86V36.5822Z" fill="#3F1F78"/>
                        <path d="M87 36.589H86V37.589H87V36.589Z" fill="#3F1F78"/>
                        <path d="M88 36.5959H87V37.5959H88V36.5959Z" fill="#3F1F78"/>
                        <path d="M89 36.6027H88V37.6027H89V36.6027Z" fill="#3F1F78"/>
                        <path d="M90 36.6096H89V37.6096H90V36.6096Z" fill="#3F1F78"/>
                        <path d="M91 36.6164H90V37.6164H91V36.6164Z" fill="#3F1F78"/>
                        <path d="M92 36.6233H91V37.6233H92V36.6233Z" fill="#3F1F78"/>
                        <path d="M93 36.6301H92V37.6301H93V36.6301Z" fill="#3F1F78"/>
                        <path d="M94 36.637H93V37.637H94V36.637Z" fill="#3F1F78"/>
                        <path d="M96 36.6507H95V37.6507H96V36.6507Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M97 36.6575H96V37.6575H97V36.6575Z" fill="#3F1F78"/>
                        <path d="M98 36.6644H97V37.6644H98V36.6644Z" fill="#3F1F78"/>
                        <path d="M99 36.6712H98V37.6712H99V36.6712Z" fill="#3F1F78"/>
                        <path d="M100 36.6781H99V37.6781H100V36.6781Z" fill="#3F1F78"/>
                        <path d="M101 36.6849H100V37.6849H101V36.6849Z" fill="#3F1F78"/>
                        <path d="M102 36.6918H101V37.6918H102V36.6918Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M103 36.6986H102V37.6986H103V36.6986Z" fill="#3F1F78"/>
                        <path d="M104 36.7055H103V37.7055H104V36.7055Z" fill="#3F1F78"/>
                        <path d="M105 36.7123H104V37.7123H105V36.7123Z" fill="#3F1F78"/>
                        <path d="M106 36.7192H105V37.7192H106V36.7192Z" fill="#3F1F78"/>
                        <path d="M107 36.726H106V37.726H107V36.726Z" fill="#3F1F78"/>
                        <path d="M108 36.7329H107V37.7329H108V36.7329Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M111 36.7534H110V37.7534H111V36.7534Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M112 36.7603H111V37.7603H112V36.7603Z" fill="#3F1F78"/>
                        <path d="M113 36.7671H112V37.7671H113V36.7671Z" fill="#3F1F78"/>
                        <path d="M114 36.774H113V37.774H114V36.774Z" fill="#3F1F78"/>
                        <path d="M115 36.7808H114V37.7808H115V36.7808Z" fill="#3F1F78"/>
                        <path d="M116 36.7877H115V37.7877H116V36.7877Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M117 36.7945H116V37.7945H117V36.7945Z" fill="#3F1F78"/>
                        <path d="M118 36.8014H117V37.8014H118V36.8014Z" fill="#3F1F78"/>
                        <path d="M119 36.8082H118V37.8082H119V36.8082Z" fill="#3F1F78"/>
                        <path d="M120 36.8151H119V37.8151H120V36.8151Z" fill="#3F1F78"/>
                        <path d="M121 36.8219H120V37.8219H121V36.8219Z" fill="#3F1F78"/>
                        <path d="M122 36.8288H121V37.8288H122V36.8288Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M125 36.8493H124V37.8493H125V36.8493Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M126 36.8562H125V37.8562H126V36.8562Z" fill="#3F1F78"/>
                        <path d="M127 36.863H126V37.863H127V36.863Z" fill="#3F1F78"/>
                        <path d="M128 36.8699H127V37.8699H128V36.8699Z" fill="#3F1F78"/>
                        <path d="M129 36.8767H128V37.8767H129V36.8767Z" fill="#3F1F78"/>
                        <path d="M130 36.8836H129V37.8836H130V36.8836Z" fill="#3F1F78"/>
                        <path d="M131 36.8904H130V37.8904H131V36.8904Z" fill="#3F1F78"/>
                        <path d="M132 36.8973H131V37.8973H132V36.8973Z" fill="#3F1F78"/>
                        <path d="M133 36.9041H132V37.9041H133V36.9041Z" fill="#3F1F78"/>
                        <path d="M134 36.911H133V37.911H134V36.911Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M6 37.0342H5V38.0342H6V37.0342Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M7 37.0411H6V38.0411H7V37.0411Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M8 37.0479H7V38.0479H8V37.0479Z" fill="#3F1F78"/>
                        <path d="M9 37.0548H8V38.0548H9V37.0548Z" fill="#3F1F78"/>
                        <path d="M10 37.0616H9V38.0616H10V37.0616Z" fill="#3F1F78"/>
                        <path d="M11 37.0685H10V38.0685H11V37.0685Z" fill="#3F1F78"/>
                        <path d="M12 37.0753H11V38.0753H12V37.0753Z" fill="#3F1F78"/>
                        <path d="M13 37.0822H12V38.0822H13V37.0822Z" fill="#3F1F78"/>
                        <path d="M14 37.089H13V38.089H14V37.089Z" fill="#3F1F78"/>
                        <path d="M15 37.0959H14V38.0959H15V37.0959Z" fill="#3F1F78"/>
                        <path d="M16 37.1027H15V38.1027H16V37.1027Z" fill="#3F1F78"/>
                        <path d="M17 37.1096H16V38.1096H17V37.1096Z" fill="#3F1F78"/>
                        <path d="M18 37.1164H17V38.1164H18V37.1164Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M26 37.1712H25V38.1712H26V37.1712Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M27 37.1781H26V38.1781H27V37.1781Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M28 37.1849H27V38.1849H28V37.1849Z" fill="#3F1F78"/>
                        <path d="M29 37.1918H28V38.1918H29V37.1918Z" fill="#3F1F78"/>
                        <path d="M30 37.1986H29V38.1986H30V37.1986Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M32 37.2123H31V38.2123H32V37.2123Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M33 37.2192H32V38.2192H33V37.2192Z" fill="#3F1F78"/>
                        <path d="M34 37.226H33V38.226H34V37.226Z" fill="#3F1F78"/>
                        <path d="M35 37.2329H34V38.2329H35V37.2329Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M36 37.2397H35V38.2397H36V37.2397Z" fill="#3F1F78"/>
                        <path d="M37 37.2466H36V38.2466H37V37.2466Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M38 37.2534H37V38.2534H38V37.2534Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M39 37.2603H38V38.2603H39V37.2603Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M40 37.2671H39V38.2671H40V37.2671Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M41 37.274H40V38.274H41V37.274Z" fill="#3F1F78"/>
                        <path d="M42 37.2808H41V38.2808H42V37.2808Z" fill="#3F1F78"/>
                        <path d="M43 37.2877H42V38.2877H43V37.2877Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M69 37.4658H68V38.4658H69V37.4658Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M70 37.4726H69V38.4726H70V37.4726Z" fill="#3F1F78"/>
                        <path d="M71 37.4795H70V38.4795H71V37.4795Z" fill="#3F1F78"/>
                        <path d="M72 37.4863H71V38.4863H72V37.4863Z" fill="#3F1F78"/>
                        <path d="M73 37.4931H72V38.4931H73V37.4931Z" fill="#3F1F78"/>
                        <path d="M74 37.5H73V38.5H74V37.5Z" fill="#3F1F78"/>
                        <path d="M75 37.5069H74V38.5069H75V37.5069Z" fill="#3F1F78"/>
                        <path d="M76 37.5137H75V38.5137H76V37.5137Z" fill="#3F1F78"/>
                        <path d="M77 37.5205H76V38.5205H77V37.5205Z" fill="#3F1F78"/>
                        <path d="M78 37.5274H77V38.5274H78V37.5274Z" fill="#3F1F78"/>
                        <path d="M79 37.5342H78V38.5342H79V37.5342Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M83 37.5616H82V38.5616H83V37.5616Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M84 37.5685H83V38.5685H84V37.5685Z" fill="#3F1F78"/>
                        <path d="M85 37.5753H84V38.5753H85V37.5753Z" fill="#3F1F78"/>
                        <path d="M86 37.5822H85V38.5822H86V37.5822Z" fill="#3F1F78"/>
                        <path d="M87 37.589H86V38.589H87V37.589Z" fill="#3F1F78"/>
                        <path d="M88 37.5959H87V38.5959H88V37.5959Z" fill="#3F1F78"/>
                        <path d="M89 37.6027H88V38.6027H89V37.6027Z" fill="#3F1F78"/>
                        <path d="M90 37.6096H89V38.6096H90V37.6096Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M91 37.6164H90V38.6164H91V37.6164Z" fill="#3F1F78"/>
                        <path d="M92 37.6233H91V38.6233H92V37.6233Z" fill="#3F1F78"/>
                        <path d="M93 37.6301H92V38.6301H93V37.6301Z" fill="#3F1F78"/>
                        <path d="M94 37.637H93V38.637H94V37.637Z" fill="#3F1F78"/>
                        <path d="M95 37.6438H94V38.6438H95V37.6438Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M97 37.6575H96V38.6575H97V37.6575Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M98 37.6644H97V38.6644H98V37.6644Z" fill="#3F1F78"/>
                        <path d="M99 37.6712H98V38.6712H99V37.6712Z" fill="#3F1F78"/>
                        <path d="M100 37.6781H99V38.6781H100V37.6781Z" fill="#3F1F78"/>
                        <path d="M101 37.6849H100V38.6849H101V37.6849Z" fill="#3F1F78"/>
                        <path d="M102 37.6918H101V38.6918H102V37.6918Z" fill="#3F1F78"/>
                        <path d="M103 37.6986H102V38.6986H103V37.6986Z" fill="#3F1F78"/>
                        <path d="M104 37.7055H103V38.7055H104V37.7055Z" fill="#3F1F78"/>
                        <path d="M105 37.7123H104V38.7123H105V37.7123Z" fill="#3F1F78"/>
                        <path d="M106 37.7192H105V38.7192H106V37.7192Z" fill="#3F1F78"/>
                        <path d="M107 37.726H106V38.726H107V37.726Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M111 37.7534H110V38.7534H111V37.7534Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M112 37.7603H111V38.7603H112V37.7603Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M113 37.7671H112V38.7671H113V37.7671Z" fill="#3F1F78"/>
                        <path d="M114 37.774H113V38.774H114V37.774Z" fill="#3F1F78"/>
                        <path d="M115 37.7808H114V38.7808H115V37.7808Z" fill="#3F1F78"/>
                        <path d="M116 37.7877H115V38.7877H116V37.7877Z" fill="#3F1F78"/>
                        <path d="M117 37.7945H116V38.7945H117V37.7945Z" fill="#3F1F78"/>
                        <path d="M118 37.8014H117V38.8014H118V37.8014Z" fill="#3F1F78"/>
                        <path d="M119 37.8082H118V38.8082H119V37.8082Z" fill="#3F1F78"/>
                        <path d="M120 37.8151H119V38.8151H120V37.8151Z" fill="#3F1F78"/>
                        <path d="M121 37.8219H120V38.8219H121V37.8219Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M122 37.8288H121V38.8288H122V37.8288Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M125 37.8493H124V38.8493H125V37.8493Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M126 37.8562H125V38.8562H126V37.8562Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M127 37.863H126V38.863H127V37.863Z" fill="#3F1F78"/>
                        <path d="M128 37.8699H127V38.8699H128V37.8699Z" fill="#3F1F78"/>
                        <path d="M129 37.8767H128V38.8767H129V37.8767Z" fill="#3F1F78"/>
                        <path d="M130 37.8836H129V38.8836H130V37.8836Z" fill="#3F1F78"/>
                        <path d="M131 37.8904H130V38.8904H131V37.8904Z" fill="#3F1F78"/>
                        <path d="M132 37.8973H131V38.8973H132V37.8973Z" fill="#3F1F78"/>
                        <path d="M133 37.9041H132V38.9041H133V37.9041Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M5 38.0274H4V39.0274H5V38.0274Z" fill="#401E78" fill-opacity="0.627451"/>
                        <path d="M6 38.0342H5V39.0342H6V38.0342Z" fill="#3F1F78"/>
                        <path d="M7 38.0411H6V39.0411H7V38.0411Z" fill="#3F1F78"/>
                        <path d="M8 38.0479H7V39.0479H8V38.0479Z" fill="#3F1F78"/>
                        <path d="M9 38.0548H8V39.0548H9V38.0548Z" fill="#3F1F78"/>
                        <path d="M10 38.0616H9V39.0616H10V38.0616Z" fill="#3F1F78"/>
                        <path d="M11 38.0685H10V39.0685H11V38.0685Z" fill="#3F1F78"/>
                        <path d="M12 38.0753H11V39.0753H12V38.0753Z" fill="#3F1F78"/>
                        <path d="M13 38.0822H12V39.0822H13V38.0822Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M14 38.089H13V39.089H14V38.089Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M15 38.0959H14V39.0959H15V38.0959Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M16 38.1027H15V39.1027H16V38.1027Z" fill="#3F1F78"/>
                        <path d="M17 38.1096H16V39.1096H17V38.1096Z" fill="#3F1F78"/>
                        <path d="M18 38.1164H17V39.1164H18V38.1164Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M27 38.1781H26V39.1781H27V38.1781Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M28 38.1849H27V39.1849H28V38.1849Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M29 38.1918H28V39.1918H29V38.1918Z" fill="#3F1F78"/>
                        <path d="M30 38.1986H29V39.1986H30V38.1986Z" fill="#3F1F78"/>
                        <path d="M31 38.2055H30V39.2055H31V38.2055Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M32 38.2123H31V39.2123H32V38.2123Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M33 38.2192H32V39.2192H33V38.2192Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M34 38.226H33V39.226H34V38.226Z" fill="#3F1F78"/>
                        <path d="M35 38.2329H34V39.2329H35V38.2329Z" fill="#3F1F78"/>
                        <path d="M36 38.2397H35V39.2397H36V38.2397Z" fill="#3F1F78"/>
                        <path d="M37 38.2466H36V39.2466H37V38.2466Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M38 38.2534H37V39.2534H38V38.2534Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M39 38.2603H38V39.2603H39V38.2603Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M40 38.2671H39V39.2671H40V38.2671Z" fill="#3F1F78"/>
                        <path d="M41 38.274H40V39.274H41V38.274Z" fill="#3F1F78"/>
                        <path d="M42 38.2808H41V39.2808H42V38.2808Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M69 38.4658H68V39.4658H69V38.4658Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M70 38.4726H69V39.4726H70V38.4726Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M71 38.4795H70V39.4795H71V38.4795Z" fill="#3F1F78"/>
                        <path d="M72 38.4863H71V39.4863H72V38.4863Z" fill="#3F1F78"/>
                        <path d="M73 38.4931H72V39.4931H73V38.4931Z" fill="#3F1F78"/>
                        <path d="M74 38.5H73V39.5H74V38.5Z" fill="#3F1F78"/>
                        <path d="M75 38.5069H74V39.5069H75V38.5069Z" fill="#3F1F78"/>
                        <path d="M76 38.5137H75V39.5137H76V38.5137Z" fill="#3F1F78"/>
                        <path d="M77 38.5205H76V39.5205H77V38.5205Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M78 38.5274H77V39.5274H78V38.5274Z" fill="#3E1E77" fill-opacity="0.435294"/>
                        <path d="M83 38.5616H82V39.5616H83V38.5616Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M84 38.5685H83V39.5685H84V38.5685Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M85 38.5753H84V39.5753H85V38.5753Z" fill="#3F1F78"/>
                        <path d="M86 38.5822H85V39.5822H86V38.5822Z" fill="#3F1F78"/>
                        <path d="M87 38.589H86V39.589H87V38.589Z" fill="#3F1F78"/>
                        <path d="M88 38.5959H87V39.5959H88V38.5959Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M89 38.6027H88V39.6027H89V38.6027Z" fill="#3E1E77" fill-opacity="0.435294"/>
                        <path d="M91 38.6164H90V39.6164H91V38.6164Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M92 38.6233H91V39.6233H92V38.6233Z" fill="#3F1F78"/>
                        <path d="M93 38.6301H92V39.6301H93V38.6301Z" fill="#3F1F78"/>
                        <path d="M94 38.637H93V39.637H94V38.637Z" fill="#3F1F78"/>
                        <path d="M95 38.6438H94V39.6438H95V38.6438Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M96 38.6507H95V39.6507H96V38.6507Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M98 38.6644H97V39.6644H98V38.6644Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M99 38.6712H98V39.6712H99V38.6712Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M100 38.6781H99V39.6781H100V38.6781Z" fill="#3F1F78"/>
                        <path d="M101 38.6849H100V39.6849H101V38.6849Z" fill="#3F1F78"/>
                        <path d="M102 38.6918H101V39.6918H102V38.6918Z" fill="#3F1F78"/>
                        <path d="M103 38.6986H102V39.6986H103V38.6986Z" fill="#3F1F78"/>
                        <path d="M104 38.7055H103V39.7055H104V38.7055Z" fill="#3F1F78"/>
                        <path d="M105 38.7123H104V39.7123H105V38.7123Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M106 38.7192H105V39.7192H106V38.7192Z" fill="#3E1E77" fill-opacity="0.435294"/>
                        <path d="M112 38.7603H111V39.7603H112V38.7603Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M113 38.7671H112V39.7671H113V38.7671Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M114 38.774H113V39.774H114V38.774Z" fill="#3F1F78"/>
                        <path d="M115 38.7808H114V39.7808H115V38.7808Z" fill="#3F1F78"/>
                        <path d="M116 38.7877H115V39.7877H116V38.7877Z" fill="#3F1F78"/>
                        <path d="M117 38.7945H116V39.7945H117V38.7945Z" fill="#3F1F78"/>
                        <path d="M118 38.8014H117V39.8014H118V38.8014Z" fill="#3F1F78"/>
                        <path d="M119 38.8082H118V39.8082H119V38.8082Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M120 38.8151H119V39.8151H120V38.8151Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M121 38.8219H120V39.8219H121V38.8219Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M126 38.8562H125V39.8562H126V38.8562Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M127 38.863H126V39.863H127V38.863Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M128 38.8699H127V39.8699H128V38.8699Z" fill="#3F1F78"/>
                        <path d="M129 38.8767H128V39.8767H129V38.8767Z" fill="#3F1F78"/>
                        <path d="M130 38.8836H129V39.8836H130V38.8836Z" fill="#3F1F78"/>
                        <path d="M131 38.8904H130V39.8904H131V38.8904Z" fill="#3F1F78"/>
                        <path d="M132 38.8973H131V39.8973H132V38.8973Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M1 39H0V40H1V39Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M2 39.0069H1V40.0069H2V39.0069Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M3 39.0137H2V40.0137H3V39.0137Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M4 39.0205H3V40.0205H4V39.0205Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M5 39.0274H4V40.0274H5V39.0274Z" fill="#3F1F78"/>
                        <path d="M6 39.0342H5V40.0342H6V39.0342Z" fill="#3F1F78"/>
                        <path d="M7 39.0411H6V40.0411H7V39.0411Z" fill="#3F1F78"/>
                        <path d="M8 39.0479H7V40.0479H8V39.0479Z" fill="#3F1F78"/>
                        <path d="M9 39.0548H8V40.0548H9V39.0548Z" fill="#3F1F78"/>
                        <path d="M10 39.0616H9V40.0616H10V39.0616Z" fill="#3F1F78"/>
                        <path d="M11 39.0685H10V40.0685H11V39.0685Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M12 39.0753H11V40.0753H12V39.0753Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M13 39.0822H12V40.0822H13V39.0822Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M14 39.089H13V40.089H14V39.089Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M15 39.0959H14V40.0959H15V39.0959Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M16 39.1027H15V40.1027H16V39.1027Z" fill="#3F1F78"/>
                        <path d="M17 39.1096H16V40.1096H17V39.1096Z" fill="#3F1F78"/>
                        <path d="M18 39.1164H17V40.1164H18V39.1164Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M28 39.1849H27V40.1849H28V39.1849Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M29 39.1918H28V40.1918H29V39.1918Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M30 39.1986H29V40.1986H30V39.1986Z" fill="#3F1F78"/>
                        <path d="M31 39.2055H30V40.2055H31V39.2055Z" fill="#3F1F78"/>
                        <path d="M32 39.2123H31V40.2123H32V39.2123Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M33 39.2192H32V40.2192H33V39.2192Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M34 39.226H33V40.226H34V39.226Z" fill="#3F1F78"/>
                        <path d="M35 39.2329H34V40.2329H35V39.2329Z" fill="#3F1F78"/>
                        <path d="M36 39.2397H35V40.2397H36V39.2397Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M37 39.2466H36V40.2466H37V39.2466Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M38 39.2534H37V40.2534H38V39.2534Z" fill="#3F1F78"/>
                        <path d="M39 39.2603H38V40.2603H39V39.2603Z" fill="#3F1F78"/>
                        <path d="M40 39.2671H39V40.2671H40V39.2671Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M41 39.274H40V40.274H41V39.274Z" fill="#3E2079" fill-opacity="0.372549"/>
                        <path d="M70 39.4726H69V40.4726H70V39.4726Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M71 39.4795H70V40.4795H71V39.4795Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M72 39.4863H71V40.4863H72V39.4863Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M73 39.4931H72V40.4931H73V39.4931Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M74 39.5H73V40.5H74V39.5Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M75 39.5069H74V40.5069H75V39.5069Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M76 39.5137H75V40.5137H76V39.5137Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M77 39.5205H76V40.5205H77V39.5205Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M84 39.5685H83V40.5685H84V39.5685Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M85 39.5753H84V40.5753H85V39.5753Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M86 39.5822H85V40.5822H86V39.5822Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M87 39.589H86V40.589H87V39.589Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M88 39.5959H87V40.5959H88V39.5959Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M92 39.6233H91V40.6233H92V39.6233Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M93 39.6301H92V40.6301H93V39.6301Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M94 39.637H93V40.637H94V39.637Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M95 39.6438H94V40.6438H95V39.6438Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M100 39.6781H99V40.6781H100V39.6781Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M101 39.6849H100V40.6849H101V39.6849Z" fill="#41207B" fill-opacity="0.309804"/>
                        <path d="M102 39.6918H101V40.6918H102V39.6918Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M103 39.6986H102V40.6986H103V39.6986Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M104 39.7055H103V40.7055H104V39.7055Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M105 39.7123H104V40.7123H105V39.7123Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M114 39.774H113V40.774H114V39.774Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M115 39.7808H114V40.7808H115V39.7808Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M116 39.7877H115V40.7877H116V39.7877Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M117 39.7945H116V40.7945H117V39.7945Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M118 39.8014H117V40.8014H118V39.8014Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M119 39.8082H118V40.8082H119V39.8082Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M121 39.8219H120V40.8219H121V39.8219Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M122 39.8288H121V40.8288H122V39.8288Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M123 39.8356H122V40.8356H123V39.8356Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M124 39.8425H123V40.8425H124V39.8425Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M125 39.8493H124V40.8493H125V39.8493Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M126 39.8562H125V40.8562H126V39.8562Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M127 39.863H126V40.863H127V39.863Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M128 39.8699H127V40.8699H128V39.8699Z" fill="#3F1F78"/>
                        <path d="M129 39.8767H128V40.8767H129V39.8767Z" fill="#3F1F78"/>
                        <path d="M130 39.8836H129V40.8836H130V39.8836Z" fill="#3F1F78"/>
                        <path d="M131 39.8904H130V40.8904H131V39.8904Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M132 39.8973H131V40.8973H132V39.8973Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M1 40H0V41H1V40Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M2 40.0069H1V41.0069H2V40.0069Z" fill="#3F1F78"/>
                        <path d="M3 40.0137H2V41.0137H3V40.0137Z" fill="#3F1F78"/>
                        <path d="M4 40.0205H3V41.0205H4V40.0205Z" fill="#3F1F78"/>
                        <path d="M5 40.0274H4V41.0274H5V40.0274Z" fill="#3F1F78"/>
                        <path d="M6 40.0342H5V41.0342H6V40.0342Z" fill="#3F1F78"/>
                        <path d="M7 40.0411H6V41.0411H7V40.0411Z" fill="#3F1F78"/>
                        <path d="M8 40.0479H7V41.0479H8V40.0479Z" fill="#3F1F78"/>
                        <path d="M9 40.0548H8V41.0548H9V40.0548Z" fill="#3F1F78"/>
                        <path d="M10 40.0616H9V41.0616H10V40.0616Z" fill="#3E1E77" fill-opacity="0.560784"/>
                        <path d="M11 40.0685H10V41.0685H11V40.0685Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M14 40.089H13V41.089H14V40.089Z" fill="#41207B" fill-opacity="0.309804"/>
                        <path d="M15 40.0959H14V41.0959H15V40.0959Z" fill="#3F1F78"/>
                        <path d="M16 40.1027H15V41.1027H16V40.1027Z" fill="#3F1F78"/>
                        <path d="M17 40.1096H16V41.1096H17V40.1096Z" fill="#3F1F78"/>
                        <path d="M18 40.1164H17V41.1164H18V40.1164Z" fill="#3F1F78"/>
                        <path d="M19 40.1233H18V41.1233H19V40.1233Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M20 40.1301H19V41.1301H20V40.1301Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M21 40.137H20V41.137H21V40.137Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M29 40.1918H28V41.1918H29V40.1918Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M30 40.1986H29V41.1986H30V40.1986Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M31 40.2055H30V41.2055H31V40.2055Z" fill="#3F1F78"/>
                        <path d="M32 40.2123H31V41.2123H32V40.2123Z" fill="#3F1F78"/>
                        <path d="M33 40.2192H32V41.2192H33V40.2192Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M34 40.226H33V41.226H34V40.226Z" fill="#3F1F78"/>
                        <path d="M35 40.2329H34V41.2329H35V40.2329Z" fill="#3F1F78"/>
                        <path d="M36 40.2397H35V41.2397H36V40.2397Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M37 40.2466H36V41.2466H37V40.2466Z" fill="#3F1F78"/>
                        <path d="M38 40.2534H37V41.2534H38V40.2534Z" fill="#3F1F78"/>
                        <path d="M39 40.2603H38V41.2603H39V40.2603Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M40 40.2671H39V41.2671H40V40.2671Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M121 40.8219H120V41.8219H121V40.8219Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M122 40.8288H121V41.8288H122V40.8288Z" fill="#3F1F78"/>
                        <path d="M123 40.8356H122V41.8356H123V40.8356Z" fill="#3F1F78"/>
                        <path d="M124 40.8425H123V41.8425H124V40.8425Z" fill="#3F1F78"/>
                        <path d="M125 40.8493H124V41.8493H125V40.8493Z" fill="#3F1F78"/>
                        <path d="M126 40.8562H125V41.8562H126V40.8562Z" fill="#3F1F78"/>
                        <path d="M127 40.863H126V41.863H127V40.863Z" fill="#3F1F78"/>
                        <path d="M128 40.8699H127V41.8699H128V40.8699Z" fill="#3F1F78"/>
                        <path d="M129 40.8767H128V41.8767H129V40.8767Z" fill="#3F1F78"/>
                        <path d="M130 40.8836H129V41.8836H130V40.8836Z" fill="#3F1F78"/>
                        <path d="M131 40.8904H130V41.8904H131V40.8904Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M1 41H0V42H1V41Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M2 41.0069H1V42.0069H2V41.0069Z" fill="#3F1F78"/>
                        <path d="M3 41.0137H2V42.0137H3V41.0137Z" fill="#3F1F78"/>
                        <path d="M4 41.0205H3V42.0205H4V41.0205Z" fill="#3F1F78"/>
                        <path d="M5 41.0274H4V42.0274H5V41.0274Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M6 41.0342H5V42.0342H6V41.0342Z" fill="#3F1F78"/>
                        <path d="M7 41.0411H6V42.0411H7V41.0411Z" fill="#3F1F78"/>
                        <path d="M8 41.0479H7V42.0479H8V41.0479Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M9 41.0548H8V42.0548H9V41.0548Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M15 41.0959H14V42.0959H15V41.0959Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M16 41.1027H15V42.1027H16V41.1027Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M17 41.1096H16V42.1096H17V41.1096Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M18 41.1164H17V42.1164H18V41.1164Z" fill="#3F1F78"/>
                        <path d="M19 41.1233H18V42.1233H19V41.1233Z" fill="#3F1F78"/>
                        <path d="M20 41.1301H19V42.1301H20V41.1301Z" fill="#3F1F78"/>
                        <path d="M21 41.137H20V42.137H21V41.137Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M28 41.1849H27V42.1849H28V41.1849Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M29 41.1918H28V42.1918H29V41.1918Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M30 41.1986H29V42.1986H30V41.1986Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M31 41.2055H30V42.2055H31V41.2055Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M32 41.2123H31V42.2123H32V41.2123Z" fill="#3F1F78"/>
                        <path d="M33 41.2192H32V42.2192H33V41.2192Z" fill="#3F1F78"/>
                        <path d="M34 41.226H33V42.226H34V41.226Z" fill="#3F1F78"/>
                        <path d="M35 41.2329H34V42.2329H35V41.2329Z" fill="#3F1F78"/>
                        <path d="M36 41.2397H35V42.2397H36V41.2397Z" fill="#3F1F78"/>
                        <path d="M37 41.2466H36V42.2466H37V41.2466Z" fill="#3F1F78"/>
                        <path d="M38 41.2534H37V42.2534H38V41.2534Z" fill="#3F1F78"/>
                        <path d="M39 41.2603H38V42.2603H39V41.2603Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M40 41.2671H39V42.2671H40V41.2671Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M41 41.274H40V42.274H41V41.274Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M120 41.8151H119V42.8151H120V41.8151Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M121 41.8219H120V42.8219H121V41.8219Z" fill="#3F1F78"/>
                        <path d="M122 41.8288H121V42.8288H122V41.8288Z" fill="#3F1F78"/>
                        <path d="M123 41.8356H122V42.8356H123V41.8356Z" fill="#3F1F78"/>
                        <path d="M124 41.8425H123V42.8425H124V41.8425Z" fill="#3F1F78"/>
                        <path d="M125 41.8493H124V42.8493H125V41.8493Z" fill="#3F1F78"/>
                        <path d="M126 41.8562H125V42.8562H126V41.8562Z" fill="#3F1F78"/>
                        <path d="M127 41.863H126V42.863H127V41.863Z" fill="#3F1F78"/>
                        <path d="M128 41.8699H127V42.8699H128V41.8699Z" fill="#3F1F78"/>
                        <path d="M129 41.8767H128V42.8767H129V41.8767Z" fill="#3F1F78"/>
                        <path d="M130 41.8836H129V42.8836H130V41.8836Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M1 42H0V43H1V42Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M2 42.0069H1V43.0069H2V42.0069Z" fill="#3F1F78"/>
                        <path d="M3 42.0137H2V43.0137H3V42.0137Z" fill="#3F1F78"/>
                        <path d="M4 42.0205H3V43.0205H4V42.0205Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M5 42.0274H4V43.0274H5V42.0274Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M6 42.0342H5V43.0342H6V42.0342Z" fill="#41207B" fill-opacity="0.309804"/>
                        <path d="M7 42.0411H6V43.0411H7V42.0411Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M17 42.1096H16V43.1096H17V42.1096Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M18 42.1164H17V43.1164H18V42.1164Z" fill="#3F1F78"/>
                        <path d="M19 42.1233H18V43.1233H19V42.1233Z" fill="#3F1F78"/>
                        <path d="M20 42.1301H19V43.1301H20V42.1301Z" fill="#3F1F78"/>
                        <path d="M21 42.137H20V43.137H21V42.137Z" fill="#3F1F78"/>
                        <path d="M22 42.1438H21V43.1438H22V42.1438Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M26 42.1712H25V43.1712H26V42.1712Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M27 42.1781H26V43.1781H27V42.1781Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M28 42.1849H27V43.1849H28V42.1849Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M29 42.1918H28V43.1918H29V42.1918Z" fill="#3F1F78"/>
                        <path d="M30 42.1986H29V43.1986H30V42.1986Z" fill="#3F1F78"/>
                        <path d="M31 42.2055H30V43.2055H31V42.2055Z" fill="#3F1F78"/>
                        <path d="M32 42.2123H31V43.2123H32V42.2123Z" fill="#3F1F78"/>
                        <path d="M33 42.2192H32V43.2192H33V42.2192Z" fill="#3F1F78"/>
                        <path d="M34 42.226H33V43.226H34V42.226Z" fill="#3F1F78"/>
                        <path d="M35 42.2329H34V43.2329H35V42.2329Z" fill="#3F1F78"/>
                        <path d="M36 42.2397H35V43.2397H36V42.2397Z" fill="#3F1F78"/>
                        <path d="M37 42.2466H36V43.2466H37V42.2466Z" fill="#3F1F78"/>
                        <path d="M38 42.2534H37V43.2534H38V42.2534Z" fill="#3F1F78"/>
                        <path d="M39 42.2603H38V43.2603H39V42.2603Z" fill="#3F1F78"/>
                        <path d="M40 42.2671H39V43.2671H40V42.2671Z" fill="#3F1F78"/>
                        <path d="M41 42.274H40V43.274H41V42.274Z" fill="#3F1F78"/>
                        <path d="M42 42.2808H41V43.2808H42V42.2808Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M43 42.2877H42V43.2877H43V42.2877Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M44 42.2945H43V43.2945H44V42.2945Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M58 42.3904H57V43.3904H58V42.3904Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M59 42.3973H58V43.3973H59V42.3973Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M60 42.4041H59V43.4041H60V42.4041Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M61 42.411H60V43.411H61V42.411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M62 42.4178H61V43.4178H62V42.4178Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M63 42.4247H62V43.4247H63V42.4247Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M64 42.4315H63V43.4315H64V42.4315Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M65 42.4384H64V43.4384H65V42.4384Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M66 42.4452H65V43.4452H66V42.4452Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M67 42.4521H66V43.4521H67V42.4521Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M80 42.5411H79V43.5411H80V42.5411Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M81 42.5479H80V43.5479H81V42.5479Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M82 42.5548H81V43.5548H82V42.5548Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M83 42.5616H82V43.5616H83V42.5616Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M84 42.5685H83V43.5685H84V42.5685Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M85 42.5753H84V43.5753H85V42.5753Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M86 42.5822H85V43.5822H86V42.5822Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M87 42.589H86V43.589H87V42.589Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M88 42.5959H87V43.5959H88V42.5959Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M89 42.6027H88V43.6027H89V42.6027Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M90 42.6096H89V43.6096H90V42.6096Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M91 42.6164H90V43.6164H91V42.6164Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M111 42.7534H110V43.7534H111V42.7534Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M112 42.7603H111V43.7603H112V42.7603Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M113 42.7671H112V43.7671H113V42.7671Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M114 42.774H113V43.774H114V42.774Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M115 42.7808H114V43.7808H115V42.7808Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M120 42.8151H119V43.8151H120V42.8151Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M121 42.8219H120V43.8219H121V42.8219Z" fill="#3F1F78"/>
                        <path d="M122 42.8288H121V43.8288H122V42.8288Z" fill="#3F1F78"/>
                        <path d="M123 42.8356H122V43.8356H123V42.8356Z" fill="#3F1F78"/>
                        <path d="M124 42.8425H123V43.8425H124V42.8425Z" fill="#3F1F78"/>
                        <path d="M125 42.8493H124V43.8493H125V42.8493Z" fill="#3F1F78"/>
                        <path d="M126 42.8562H125V43.8562H126V42.8562Z" fill="#3F1F78"/>
                        <path d="M127 42.863H126V43.863H127V42.863Z" fill="#3F1F78"/>
                        <path d="M128 42.8699H127V43.8699H128V42.8699Z" fill="#3F1F78"/>
                        <path d="M129 42.8767H128V43.8767H129V42.8767Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M132 42.8973H131V43.8973H132V42.8973Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M133 42.9041H132V43.9041H133V42.9041Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M134 42.911H133V43.911H134V42.911Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M135 42.9178H134V43.9178H135V42.9178Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M136 42.9247H135V43.9247H136V42.9247Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M137 42.9315H136V43.9315H137V42.9315Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M138 42.9384H137V43.9384H138V42.9384Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M139 42.9452H138V43.9452H139V42.9452Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M2 43.0069H1V44.0069H2V43.0069Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M3 43.0137H2V44.0137H3V43.0137Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M4 43.0205H3V44.0205H4V43.0205Z" fill="#3F1F78"/>
                        <path d="M5 43.0274H4V44.0274H5V43.0274Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M17 43.1096H16V44.1096H17V43.1096Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M18 43.1164H17V44.1164H18V43.1164Z" fill="#3F1F78"/>
                        <path d="M19 43.1233H18V44.1233H19V43.1233Z" fill="#3F1F78"/>
                        <path d="M20 43.1301H19V44.1301H20V43.1301Z" fill="#3F1F78"/>
                        <path d="M21 43.137H20V44.137H21V43.137Z" fill="#3F1F78"/>
                        <path d="M22 43.1438H21V44.1438H22V43.1438Z" fill="#3F1F78"/>
                        <path d="M23 43.1507H22V44.1507H23V43.1507Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M24 43.1575H23V44.1575H24V43.1575Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M25 43.1644H24V44.1644H25V43.1644Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M26 43.1712H25V44.1712H26V43.1712Z" fill="#3F1F78"/>
                        <path d="M27 43.1781H26V44.1781H27V43.1781Z" fill="#3F1F78"/>
                        <path d="M28 43.1849H27V44.1849H28V43.1849Z" fill="#3F1F78"/>
                        <path d="M29 43.1918H28V44.1918H29V43.1918Z" fill="#3F1F78"/>
                        <path d="M30 43.1986H29V44.1986H30V43.1986Z" fill="#3F1F78"/>
                        <path d="M31 43.2055H30V44.2055H31V43.2055Z" fill="#3F1F78"/>
                        <path d="M32 43.2123H31V44.2123H32V43.2123Z" fill="#3F1F78"/>
                        <path d="M33 43.2192H32V44.2192H33V43.2192Z" fill="#3F1F78"/>
                        <path d="M34 43.226H33V44.226H34V43.226Z" fill="#3F1F78"/>
                        <path d="M35 43.2329H34V44.2329H35V43.2329Z" fill="#3F1F78"/>
                        <path d="M36 43.2397H35V44.2397H36V43.2397Z" fill="#3F1F78"/>
                        <path d="M37 43.2466H36V44.2466H37V43.2466Z" fill="#3F1F78"/>
                        <path d="M38 43.2534H37V44.2534H38V43.2534Z" fill="#3F1F78"/>
                        <path d="M39 43.2603H38V44.2603H39V43.2603Z" fill="#3F1F78"/>
                        <path d="M40 43.2671H39V44.2671H40V43.2671Z" fill="#3F1F78"/>
                        <path d="M41 43.274H40V44.274H41V43.274Z" fill="#3F1F78"/>
                        <path d="M42 43.2808H41V44.2808H42V43.2808Z" fill="#3F1F78"/>
                        <path d="M43 43.2877H42V44.2877H43V43.2877Z" fill="#3F1F78"/>
                        <path d="M44 43.2945H43V44.2945H44V43.2945Z" fill="#3F1F78"/>
                        <path d="M45 43.3014H44V44.3014H45V43.3014Z" fill="#3E2077" fill-opacity="0.560784"/>
                        <path d="M46 43.3082H45V44.3082H46V43.3082Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M58 43.3904H57V44.3904H58V43.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 43.3973H58V44.3973H59V43.3973Z" fill="#3F1F78"/>
                        <path d="M60 43.4041H59V44.4041H60V43.4041Z" fill="#3F1F78"/>
                        <path d="M61 43.411H60V44.411H61V43.411Z" fill="#3F1F78"/>
                        <path d="M62 43.4178H61V44.4178H62V43.4178Z" fill="#3F1F78"/>
                        <path d="M63 43.4247H62V44.4247H63V43.4247Z" fill="#3F1F78"/>
                        <path d="M64 43.4315H63V44.4315H64V43.4315Z" fill="#3F1F78"/>
                        <path d="M65 43.4384H64V44.4384H65V43.4384Z" fill="#3F1F78"/>
                        <path d="M66 43.4452H65V44.4452H66V43.4452Z" fill="#3F1F78"/>
                        <path d="M67 43.4521H66V44.4521H67V43.4521Z" fill="#3F1F78"/>
                        <path d="M68 43.4589H67V44.4589H68V43.4589Z" fill="#3F1F78"/>
                        <path d="M69 43.4658H68V44.4658H69V43.4658Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M70 43.4726H69V44.4726H70V43.4726Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M71 43.4795H70V44.4795H71V43.4795Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M80 43.5411H79V44.5411H80V43.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 43.5479H80V44.5479H81V43.5479Z" fill="#3F1F78"/>
                        <path d="M82 43.5548H81V44.5548H82V43.5548Z" fill="#3F1F78"/>
                        <path d="M83 43.5616H82V44.5616H83V43.5616Z" fill="#3F1F78"/>
                        <path d="M84 43.5685H83V44.5685H84V43.5685Z" fill="#3F1F78"/>
                        <path d="M85 43.5753H84V44.5753H85V43.5753Z" fill="#3F1F78"/>
                        <path d="M86 43.5822H85V44.5822H86V43.5822Z" fill="#3F1F78"/>
                        <path d="M87 43.589H86V44.589H87V43.589Z" fill="#3F1F78"/>
                        <path d="M88 43.5959H87V44.5959H88V43.5959Z" fill="#3F1F78"/>
                        <path d="M89 43.6027H88V44.6027H89V43.6027Z" fill="#3F1F78"/>
                        <path d="M90 43.6096H89V44.6096H90V43.6096Z" fill="#3F1F78"/>
                        <path d="M91 43.6164H90V44.6164H91V43.6164Z" fill="#3F1F78"/>
                        <path d="M92 43.6233H91V44.6233H92V43.6233Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M93 43.6301H92V44.6301H93V43.6301Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M94 43.637H93V44.637H94V43.637Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M108 43.7329H107V44.7329H108V43.7329Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M109 43.7397H108V44.7397H109V43.7397Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M110 43.7466H109V44.7466H110V43.7466Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M111 43.7534H110V44.7534H111V43.7534Z" fill="#3F1F78"/>
                        <path d="M112 43.7603H111V44.7603H112V43.7603Z" fill="#3F1F78"/>
                        <path d="M113 43.7671H112V44.7671H113V43.7671Z" fill="#3F1F78"/>
                        <path d="M114 43.774H113V44.774H114V43.774Z" fill="#3F1F78"/>
                        <path d="M115 43.7808H114V44.7808H115V43.7808Z" fill="#3F1F78"/>
                        <path d="M116 43.7877H115V44.7877H116V43.7877Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M117 43.7945H116V44.7945H117V43.7945Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M118 43.8014H117V44.8014H118V43.8014Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M121 43.8219H120V44.8219H121V43.8219Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M122 43.8288H121V44.8288H122V43.8288Z" fill="#3F1F78"/>
                        <path d="M123 43.8356H122V44.8356H123V43.8356Z" fill="#3F1F78"/>
                        <path d="M124 43.8425H123V44.8425H124V43.8425Z" fill="#3F1F78"/>
                        <path d="M125 43.8493H124V44.8493H125V43.8493Z" fill="#3F1F78"/>
                        <path d="M126 43.8562H125V44.8562H126V43.8562Z" fill="#3F1F78"/>
                        <path d="M127 43.863H126V44.863H127V43.863Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M128 43.8699H127V44.8699H128V43.8699Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M131 43.8904H130V44.8904H131V43.8904Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M132 43.8973H131V44.8973H132V43.8973Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M133 43.9041H132V44.9041H133V43.9041Z" fill="#3F1F78"/>
                        <path d="M134 43.911H133V44.911H134V43.911Z" fill="#3F1F78"/>
                        <path d="M135 43.9178H134V44.9178H135V43.9178Z" fill="#3F1F78"/>
                        <path d="M136 43.9247H135V44.9247H136V43.9247Z" fill="#3F1F78"/>
                        <path d="M137 43.9315H136V44.9315H137V43.9315Z" fill="#3F1F78"/>
                        <path d="M138 43.9384H137V44.9384H138V43.9384Z" fill="#3F1F78"/>
                        <path d="M139 43.9452H138V44.9452H139V43.9452Z" fill="#3F1F78"/>
                        <path d="M140 43.9521H139V44.9521H140V43.9521Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M141 43.9589H140V44.9589H141V43.9589Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M1 44H0V45H1V44Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M2 44.0069H1V45.0069H2V44.0069Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M3 44.0137H2V45.0137H3V44.0137Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M4 44.0205H3V45.0205H4V44.0205Z" fill="#3F1F78"/>
                        <path d="M5 44.0274H4V45.0274H5V44.0274Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M17 44.1096H16V45.1096H17V44.1096Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M18 44.1164H17V45.1164H18V44.1164Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M19 44.1233H18V45.1233H19V44.1233Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M20 44.1301H19V45.1301H20V44.1301Z" fill="#3F1F78"/>
                        <path d="M21 44.137H20V45.137H21V44.137Z" fill="#3F1F78"/>
                        <path d="M22 44.1438H21V45.1438H22V44.1438Z" fill="#3F1F78"/>
                        <path d="M23 44.1507H22V45.1507H23V44.1507Z" fill="#3F1F78"/>
                        <path d="M24 44.1575H23V45.1575H24V44.1575Z" fill="#3F1F78"/>
                        <path d="M25 44.1644H24V45.1644H25V44.1644Z" fill="#3F1F78"/>
                        <path d="M26 44.1712H25V45.1712H26V44.1712Z" fill="#3F1F78"/>
                        <path d="M27 44.1781H26V45.1781H27V44.1781Z" fill="#3F1F78"/>
                        <path d="M28 44.1849H27V45.1849H28V44.1849Z" fill="#3F1F78"/>
                        <path d="M29 44.1918H28V45.1918H29V44.1918Z" fill="#3F1F78"/>
                        <path d="M30 44.1986H29V45.1986H30V44.1986Z" fill="#3F1F78"/>
                        <path d="M31 44.2055H30V45.2055H31V44.2055Z" fill="#3F1F78"/>
                        <path d="M32 44.2123H31V45.2123H32V44.2123Z" fill="#3F1F78"/>
                        <path d="M33 44.2192H32V45.2192H33V44.2192Z" fill="#3F1F78"/>
                        <path d="M34 44.226H33V45.226H34V44.226Z" fill="#3F1F78"/>
                        <path d="M35 44.2329H34V45.2329H35V44.2329Z" fill="#3F1F78"/>
                        <path d="M36 44.2397H35V45.2397H36V44.2397Z" fill="#3F1F78"/>
                        <path d="M37 44.2466H36V45.2466H37V44.2466Z" fill="#3F1F78"/>
                        <path d="M38 44.2534H37V45.2534H38V44.2534Z" fill="#3F1F78"/>
                        <path d="M39 44.2603H38V45.2603H39V44.2603Z" fill="#3F1F78"/>
                        <path d="M40 44.2671H39V45.2671H40V44.2671Z" fill="#3F1F78"/>
                        <path d="M41 44.274H40V45.274H41V44.274Z" fill="#3F1F78"/>
                        <path d="M42 44.2808H41V45.2808H42V44.2808Z" fill="#3F1F78"/>
                        <path d="M43 44.2877H42V45.2877H43V44.2877Z" fill="#3F1F78"/>
                        <path d="M44 44.2945H43V45.2945H44V44.2945Z" fill="#3F1F78"/>
                        <path d="M45 44.3014H44V45.3014H45V44.3014Z" fill="#3F1F78"/>
                        <path d="M46 44.3082H45V45.3082H46V44.3082Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M47 44.3151H46V45.3151H47V44.3151Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M58 44.3904H57V45.3904H58V44.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 44.3973H58V45.3973H59V44.3973Z" fill="#3F1F78"/>
                        <path d="M60 44.4041H59V45.4041H60V44.4041Z" fill="#3F1F78"/>
                        <path d="M61 44.411H60V45.411H61V44.411Z" fill="#3F1F78"/>
                        <path d="M62 44.4178H61V45.4178H62V44.4178Z" fill="#3F1F78"/>
                        <path d="M63 44.4247H62V45.4247H63V44.4247Z" fill="#3F1F78"/>
                        <path d="M64 44.4315H63V45.4315H64V44.4315Z" fill="#3F1F78"/>
                        <path d="M65 44.4384H64V45.4384H65V44.4384Z" fill="#3F1F78"/>
                        <path d="M66 44.4452H65V45.4452H66V44.4452Z" fill="#3F1F78"/>
                        <path d="M67 44.4521H66V45.4521H67V44.4521Z" fill="#3F1F78"/>
                        <path d="M68 44.4589H67V45.4589H68V44.4589Z" fill="#3F1F78"/>
                        <path d="M69 44.4658H68V45.4658H69V44.4658Z" fill="#3F1F78"/>
                        <path d="M70 44.4726H69V45.4726H70V44.4726Z" fill="#3F1F78"/>
                        <path d="M71 44.4795H70V45.4795H71V44.4795Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M72 44.4863H71V45.4863H72V44.4863Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M80 44.5411H79V45.5411H80V44.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 44.5479H80V45.5479H81V44.5479Z" fill="#3F1F78"/>
                        <path d="M82 44.5548H81V45.5548H82V44.5548Z" fill="#3F1F78"/>
                        <path d="M83 44.5616H82V45.5616H83V44.5616Z" fill="#3F1F78"/>
                        <path d="M84 44.5685H83V45.5685H84V44.5685Z" fill="#3F1F78"/>
                        <path d="M85 44.5753H84V45.5753H85V44.5753Z" fill="#3F1F78"/>
                        <path d="M86 44.5822H85V45.5822H86V44.5822Z" fill="#3F1F78"/>
                        <path d="M87 44.589H86V45.589H87V44.589Z" fill="#3F1F78"/>
                        <path d="M88 44.5959H87V45.5959H88V44.5959Z" fill="#3F1F78"/>
                        <path d="M89 44.6027H88V45.6027H89V44.6027Z" fill="#3F1F78"/>
                        <path d="M90 44.6096H89V45.6096H90V44.6096Z" fill="#3F1F78"/>
                        <path d="M91 44.6164H90V45.6164H91V44.6164Z" fill="#3F1F78"/>
                        <path d="M92 44.6233H91V45.6233H92V44.6233Z" fill="#3F1F78"/>
                        <path d="M93 44.6301H92V45.6301H93V44.6301Z" fill="#3F1F78"/>
                        <path d="M94 44.637H93V45.637H94V44.637Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M95 44.6438H94V45.6438H95V44.6438Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M106 44.7192H105V45.7192H106V44.7192Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M107 44.726H106V45.726H107V44.726Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M108 44.7329H107V45.7329H108V44.7329Z" fill="#3F1F78"/>
                        <path d="M109 44.7397H108V45.7397H109V44.7397Z" fill="#3F1F78"/>
                        <path d="M110 44.7466H109V45.7466H110V44.7466Z" fill="#3F1F78"/>
                        <path d="M111 44.7534H110V45.7534H111V44.7534Z" fill="#3F1F78"/>
                        <path d="M112 44.7603H111V45.7603H112V44.7603Z" fill="#3F1F78"/>
                        <path d="M113 44.7671H112V45.7671H113V44.7671Z" fill="#3F1F78"/>
                        <path d="M114 44.774H113V45.774H114V44.774Z" fill="#3F1F78"/>
                        <path d="M115 44.7808H114V45.7808H115V44.7808Z" fill="#3F1F78"/>
                        <path d="M116 44.7877H115V45.7877H116V44.7877Z" fill="#3F1F78"/>
                        <path d="M117 44.7945H116V45.7945H117V44.7945Z" fill="#3F1F78"/>
                        <path d="M118 44.8014H117V45.8014H118V44.8014Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M119 44.8082H118V45.8082H119V44.8082Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M121 44.8219H120V45.8219H121V44.8219Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M122 44.8288H121V45.8288H122V44.8288Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M123 44.8356H122V45.8356H123V44.8356Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M124 44.8425H123V45.8425H124V44.8425Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M125 44.8493H124V45.8493H125V44.8493Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M126 44.8562H125V45.8562H126V44.8562Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M127 44.863H126V45.863H127V44.863Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M130 44.8836H129V45.8836H130V44.8836Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M131 44.8904H130V45.8904H131V44.8904Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M132 44.8973H131V45.8973H132V44.8973Z" fill="#3F1F78"/>
                        <path d="M133 44.9041H132V45.9041H133V44.9041Z" fill="#3F1F78"/>
                        <path d="M134 44.911H133V45.911H134V44.911Z" fill="#3F1F78"/>
                        <path d="M135 44.9178H134V45.9178H135V44.9178Z" fill="#3F1F78"/>
                        <path d="M136 44.9247H135V45.9247H136V44.9247Z" fill="#3F1F78"/>
                        <path d="M137 44.9315H136V45.9315H137V44.9315Z" fill="#3F1F78"/>
                        <path d="M138 44.9384H137V45.9384H138V44.9384Z" fill="#3F1F78"/>
                        <path d="M139 44.9452H138V45.9452H139V44.9452Z" fill="#3F1F78"/>
                        <path d="M140 44.9521H139V45.9521H140V44.9521Z" fill="#3F1F78"/>
                        <path d="M141 44.9589H140V45.9589H141V44.9589Z" fill="#3F1F78"/>
                        <path d="M142 44.9658H141V45.9658H142V44.9658Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M143 44.9726H142V45.9726H143V44.9726Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M1 45H0V46H1V45Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M2 45.0069H1V46.0069H2V45.0069Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M3 45.0137H2V46.0137H3V45.0137Z" fill="#3F1F78"/>
                        <path d="M4 45.0205H3V46.0205H4V45.0205Z" fill="#3F1F78"/>
                        <path d="M5 45.0274H4V46.0274H5V45.0274Z" fill="#3F1F78"/>
                        <path d="M6 45.0342H5V46.0342H6V45.0342Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M21 45.137H20V46.137H21V45.137Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M22 45.1438H21V46.1438H22V45.1438Z" fill="#3F1F78"/>
                        <path d="M23 45.1507H22V46.1507H23V45.1507Z" fill="#3F1F78"/>
                        <path d="M24 45.1575H23V46.1575H24V45.1575Z" fill="#3F1F78"/>
                        <path d="M25 45.1644H24V46.1644H25V45.1644Z" fill="#3F1F78"/>
                        <path d="M26 45.1712H25V46.1712H26V45.1712Z" fill="#3F1F78"/>
                        <path d="M27 45.1781H26V46.1781H27V45.1781Z" fill="#3F1F78"/>
                        <path d="M28 45.1849H27V46.1849H28V45.1849Z" fill="#3F1F78"/>
                        <path d="M29 45.1918H28V46.1918H29V45.1918Z" fill="#3F1F78"/>
                        <path d="M30 45.1986H29V46.1986H30V45.1986Z" fill="#3F1F78"/>
                        <path d="M31 45.2055H30V46.2055H31V45.2055Z" fill="#3F1F78"/>
                        <path d="M32 45.2123H31V46.2123H32V45.2123Z" fill="#3F1F78"/>
                        <path d="M33 45.2192H32V46.2192H33V45.2192Z" fill="#3F1F78"/>
                        <path d="M34 45.226H33V46.226H34V45.226Z" fill="#3F1F78"/>
                        <path d="M35 45.2329H34V46.2329H35V45.2329Z" fill="#3F1F78"/>
                        <path d="M36 45.2397H35V46.2397H36V45.2397Z" fill="#3F1F78"/>
                        <path d="M37 45.2466H36V46.2466H37V45.2466Z" fill="#3F1F78"/>
                        <path d="M38 45.2534H37V46.2534H38V45.2534Z" fill="#3F1F78"/>
                        <path d="M39 45.2603H38V46.2603H39V45.2603Z" fill="#3F1F78"/>
                        <path d="M40 45.2671H39V46.2671H40V45.2671Z" fill="#3F1F78"/>
                        <path d="M41 45.274H40V46.274H41V45.274Z" fill="#3F1F78"/>
                        <path d="M42 45.2808H41V46.2808H42V45.2808Z" fill="#3F1F78"/>
                        <path d="M43 45.2877H42V46.2877H43V45.2877Z" fill="#3F1F78"/>
                        <path d="M44 45.2945H43V46.2945H44V45.2945Z" fill="#3F1F78"/>
                        <path d="M45 45.3014H44V46.3014H45V45.3014Z" fill="#3F1F78"/>
                        <path d="M46 45.3082H45V46.3082H46V45.3082Z" fill="#3F1F78"/>
                        <path d="M47 45.3151H46V46.3151H47V45.3151Z" fill="#3F1F78"/>
                        <path d="M48 45.3219H47V46.3219H48V45.3219Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M58 45.3904H57V46.3904H58V45.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 45.3973H58V46.3973H59V45.3973Z" fill="#3F1F78"/>
                        <path d="M60 45.4041H59V46.4041H60V45.4041Z" fill="#3F1F78"/>
                        <path d="M61 45.411H60V46.411H61V45.411Z" fill="#3F1F78"/>
                        <path d="M62 45.4178H61V46.4178H62V45.4178Z" fill="#3F1F78"/>
                        <path d="M63 45.4247H62V46.4247H63V45.4247Z" fill="#3F1F78"/>
                        <path d="M64 45.4315H63V46.4315H64V45.4315Z" fill="#3F1F78"/>
                        <path d="M65 45.4384H64V46.4384H65V45.4384Z" fill="#3F1F78"/>
                        <path d="M66 45.4452H65V46.4452H66V45.4452Z" fill="#3F1F78"/>
                        <path d="M67 45.4521H66V46.4521H67V45.4521Z" fill="#3F1F78"/>
                        <path d="M68 45.4589H67V46.4589H68V45.4589Z" fill="#3F1F78"/>
                        <path d="M69 45.4658H68V46.4658H69V45.4658Z" fill="#3F1F78"/>
                        <path d="M70 45.4726H69V46.4726H70V45.4726Z" fill="#3F1F78"/>
                        <path d="M71 45.4795H70V46.4795H71V45.4795Z" fill="#3F1F78"/>
                        <path d="M72 45.4863H71V46.4863H72V45.4863Z" fill="#3F1F78"/>
                        <path d="M73 45.4931H72V46.4931H73V45.4931Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M74 45.5H73V46.5H74V45.5Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M80 45.5411H79V46.5411H80V45.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 45.5479H80V46.5479H81V45.5479Z" fill="#3F1F78"/>
                        <path d="M82 45.5548H81V46.5548H82V45.5548Z" fill="#3F1F78"/>
                        <path d="M83 45.5616H82V46.5616H83V45.5616Z" fill="#3F1F78"/>
                        <path d="M84 45.5685H83V46.5685H84V45.5685Z" fill="#3F1F78"/>
                        <path d="M85 45.5753H84V46.5753H85V45.5753Z" fill="#3F1F78"/>
                        <path d="M86 45.5822H85V46.5822H86V45.5822Z" fill="#3F1F78"/>
                        <path d="M87 45.589H86V46.589H87V45.589Z" fill="#3F1F78"/>
                        <path d="M88 45.5959H87V46.5959H88V45.5959Z" fill="#3F1F78"/>
                        <path d="M89 45.6027H88V46.6027H89V45.6027Z" fill="#3F1F78"/>
                        <path d="M90 45.6096H89V46.6096H90V45.6096Z" fill="#3F1F78"/>
                        <path d="M91 45.6164H90V46.6164H91V45.6164Z" fill="#3F1F78"/>
                        <path d="M92 45.6233H91V46.6233H92V45.6233Z" fill="#3F1F78"/>
                        <path d="M93 45.6301H92V46.6301H93V45.6301Z" fill="#3F1F78"/>
                        <path d="M94 45.637H93V46.637H94V45.637Z" fill="#3F1F78"/>
                        <path d="M95 45.6438H94V46.6438H95V45.6438Z" fill="#3F1F78"/>
                        <path d="M96 45.6507H95V46.6507H96V45.6507Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M105 45.7123H104V46.7123H105V45.7123Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M106 45.7192H105V46.7192H106V45.7192Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M107 45.726H106V46.726H107V45.726Z" fill="#3F1F78"/>
                        <path d="M108 45.7329H107V46.7329H108V45.7329Z" fill="#3F1F78"/>
                        <path d="M109 45.7397H108V46.7397H109V45.7397Z" fill="#3F1F78"/>
                        <path d="M110 45.7466H109V46.7466H110V45.7466Z" fill="#3F1F78"/>
                        <path d="M111 45.7534H110V46.7534H111V45.7534Z" fill="#3F1F78"/>
                        <path d="M112 45.7603H111V46.7603H112V45.7603Z" fill="#3F1F78"/>
                        <path d="M113 45.7671H112V46.7671H113V45.7671Z" fill="#3F1F78"/>
                        <path d="M114 45.774H113V46.774H114V45.774Z" fill="#3F1F78"/>
                        <path d="M115 45.7808H114V46.7808H115V45.7808Z" fill="#3F1F78"/>
                        <path d="M116 45.7877H115V46.7877H116V45.7877Z" fill="#3F1F78"/>
                        <path d="M117 45.7945H116V46.7945H117V45.7945Z" fill="#3F1F78"/>
                        <path d="M118 45.8014H117V46.8014H118V45.8014Z" fill="#3F1F78"/>
                        <path d="M119 45.8082H118V46.8082H119V45.8082Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M129 45.8767H128V46.8767H129V45.8767Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M130 45.8836H129V46.8836H130V45.8836Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M131 45.8904H130V46.8904H131V45.8904Z" fill="#3F1F78"/>
                        <path d="M132 45.8973H131V46.8973H132V45.8973Z" fill="#3F1F78"/>
                        <path d="M133 45.9041H132V46.9041H133V45.9041Z" fill="#3F1F78"/>
                        <path d="M134 45.911H133V46.911H134V45.911Z" fill="#3F1F78"/>
                        <path d="M135 45.9178H134V46.9178H135V45.9178Z" fill="#3F1F78"/>
                        <path d="M136 45.9247H135V46.9247H136V45.9247Z" fill="#3F1F78"/>
                        <path d="M137 45.9315H136V46.9315H137V45.9315Z" fill="#3F1F78"/>
                        <path d="M138 45.9384H137V46.9384H138V45.9384Z" fill="#3F1F78"/>
                        <path d="M139 45.9452H138V46.9452H139V45.9452Z" fill="#3F1F78"/>
                        <path d="M140 45.9521H139V46.9521H140V45.9521Z" fill="#3F1F78"/>
                        <path d="M141 45.9589H140V46.9589H141V45.9589Z" fill="#3F1F78"/>
                        <path d="M142 45.9658H141V46.9658H142V45.9658Z" fill="#3F1F78"/>
                        <path d="M143 45.9726H142V46.9726H143V45.9726Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M144 45.9795H143V46.9795H144V45.9795Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M2 46.0069H1V47.0069H2V46.0069Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M3 46.0137H2V47.0137H3V46.0137Z" fill="#3F1F78"/>
                        <path d="M4 46.0205H3V47.0205H4V46.0205Z" fill="#3F1F78"/>
                        <path d="M5 46.0274H4V47.0274H5V46.0274Z" fill="#3F1F78"/>
                        <path d="M6 46.0342H5V47.0342H6V46.0342Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M7 46.0411H6V47.0411H7V46.0411Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M20 46.1301H19V47.1301H20V46.1301Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M21 46.137H20V47.137H21V46.137Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M22 46.1438H21V47.1438H22V46.1438Z" fill="#3F1F78"/>
                        <path d="M23 46.1507H22V47.1507H23V46.1507Z" fill="#3F1F78"/>
                        <path d="M24 46.1575H23V47.1575H24V46.1575Z" fill="#3F1F78"/>
                        <path d="M25 46.1644H24V47.1644H25V46.1644Z" fill="#3F1F78"/>
                        <path d="M26 46.1712H25V47.1712H26V46.1712Z" fill="#3F1F78"/>
                        <path d="M27 46.1781H26V47.1781H27V46.1781Z" fill="#3F1F78"/>
                        <path d="M28 46.1849H27V47.1849H28V46.1849Z" fill="#3F1F78"/>
                        <path d="M29 46.1918H28V47.1918H29V46.1918Z" fill="#3F1F78"/>
                        <path d="M30 46.1986H29V47.1986H30V46.1986Z" fill="#3F1F78"/>
                        <path d="M31 46.2055H30V47.2055H31V46.2055Z" fill="#3F1F78"/>
                        <path d="M32 46.2123H31V47.2123H32V46.2123Z" fill="#3F1F78"/>
                        <path d="M33 46.2192H32V47.2192H33V46.2192Z" fill="#3F1F78"/>
                        <path d="M34 46.226H33V47.226H34V46.226Z" fill="#3F1F78"/>
                        <path d="M35 46.2329H34V47.2329H35V46.2329Z" fill="#3F1F78"/>
                        <path d="M36 46.2397H35V47.2397H36V46.2397Z" fill="#3F1F78"/>
                        <path d="M37 46.2466H36V47.2466H37V46.2466Z" fill="#3F1F78"/>
                        <path d="M38 46.2534H37V47.2534H38V46.2534Z" fill="#3F1F78"/>
                        <path d="M39 46.2603H38V47.2603H39V46.2603Z" fill="#3F1F78"/>
                        <path d="M40 46.2671H39V47.2671H40V46.2671Z" fill="#3F1F78"/>
                        <path d="M41 46.274H40V47.274H41V46.274Z" fill="#3F1F78"/>
                        <path d="M42 46.2808H41V47.2808H42V46.2808Z" fill="#3F1F78"/>
                        <path d="M43 46.2877H42V47.2877H43V46.2877Z" fill="#3F1F78"/>
                        <path d="M44 46.2945H43V47.2945H44V46.2945Z" fill="#3F1F78"/>
                        <path d="M45 46.3014H44V47.3014H45V46.3014Z" fill="#3F1F78"/>
                        <path d="M46 46.3082H45V47.3082H46V46.3082Z" fill="#3F1F78"/>
                        <path d="M47 46.3151H46V47.3151H47V46.3151Z" fill="#3F1F78"/>
                        <path d="M48 46.3219H47V47.3219H48V46.3219Z" fill="#3F1F78"/>
                        <path d="M49 46.3288H48V47.3288H49V46.3288Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M58 46.3904H57V47.3904H58V46.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 46.3973H58V47.3973H59V46.3973Z" fill="#3F1F78"/>
                        <path d="M60 46.4041H59V47.4041H60V46.4041Z" fill="#3F1F78"/>
                        <path d="M61 46.411H60V47.411H61V46.411Z" fill="#3F1F78"/>
                        <path d="M62 46.4178H61V47.4178H62V46.4178Z" fill="#3F1F78"/>
                        <path d="M63 46.4247H62V47.4247H63V46.4247Z" fill="#3F1F78"/>
                        <path d="M64 46.4315H63V47.4315H64V46.4315Z" fill="#3F1F78"/>
                        <path d="M65 46.4384H64V47.4384H65V46.4384Z" fill="#3F1F78"/>
                        <path d="M66 46.4452H65V47.4452H66V46.4452Z" fill="#3F1F78"/>
                        <path d="M67 46.4521H66V47.4521H67V46.4521Z" fill="#3F1F78"/>
                        <path d="M68 46.4589H67V47.4589H68V46.4589Z" fill="#3F1F78"/>
                        <path d="M69 46.4658H68V47.4658H69V46.4658Z" fill="#3F1F78"/>
                        <path d="M70 46.4726H69V47.4726H70V46.4726Z" fill="#3F1F78"/>
                        <path d="M71 46.4795H70V47.4795H71V46.4795Z" fill="#3F1F78"/>
                        <path d="M72 46.4863H71V47.4863H72V46.4863Z" fill="#3F1F78"/>
                        <path d="M73 46.4931H72V47.4931H73V46.4931Z" fill="#3F1F78"/>
                        <path d="M74 46.5H73V47.5H74V46.5Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M75 46.5069H74V47.5069H75V46.5069Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M80 46.5411H79V47.5411H80V46.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 46.5479H80V47.5479H81V46.5479Z" fill="#3F1F78"/>
                        <path d="M82 46.5548H81V47.5548H82V46.5548Z" fill="#3F1F78"/>
                        <path d="M83 46.5616H82V47.5616H83V46.5616Z" fill="#3F1F78"/>
                        <path d="M84 46.5685H83V47.5685H84V46.5685Z" fill="#3F1F78"/>
                        <path d="M85 46.5753H84V47.5753H85V46.5753Z" fill="#3F1F78"/>
                        <path d="M86 46.5822H85V47.5822H86V46.5822Z" fill="#3F1F78"/>
                        <path d="M87 46.589H86V47.589H87V46.589Z" fill="#3F1F78"/>
                        <path d="M88 46.5959H87V47.5959H88V46.5959Z" fill="#3F1F78"/>
                        <path d="M89 46.6027H88V47.6027H89V46.6027Z" fill="#3F1F78"/>
                        <path d="M90 46.6096H89V47.6096H90V46.6096Z" fill="#3F1F78"/>
                        <path d="M91 46.6164H90V47.6164H91V46.6164Z" fill="#3F1F78"/>
                        <path d="M92 46.6233H91V47.6233H92V46.6233Z" fill="#3F1F78"/>
                        <path d="M93 46.6301H92V47.6301H93V46.6301Z" fill="#3F1F78"/>
                        <path d="M94 46.637H93V47.637H94V46.637Z" fill="#3F1F78"/>
                        <path d="M95 46.6438H94V47.6438H95V46.6438Z" fill="#3F1F78"/>
                        <path d="M96 46.6507H95V47.6507H96V46.6507Z" fill="#3F1F78"/>
                        <path d="M97 46.6575H96V47.6575H97V46.6575Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M104 46.7055H103V47.7055H104V46.7055Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M105 46.7123H104V47.7123H105V46.7123Z" fill="#3F1F78"/>
                        <path d="M106 46.7192H105V47.7192H106V46.7192Z" fill="#3F1F78"/>
                        <path d="M107 46.726H106V47.726H107V46.726Z" fill="#3F1F78"/>
                        <path d="M108 46.7329H107V47.7329H108V46.7329Z" fill="#3F1F78"/>
                        <path d="M109 46.7397H108V47.7397H109V46.7397Z" fill="#3F1F78"/>
                        <path d="M110 46.7466H109V47.7466H110V46.7466Z" fill="#3F1F78"/>
                        <path d="M111 46.7534H110V47.7534H111V46.7534Z" fill="#3F1F78"/>
                        <path d="M112 46.7603H111V47.7603H112V46.7603Z" fill="#3F1F78"/>
                        <path d="M113 46.7671H112V47.7671H113V46.7671Z" fill="#3F1F78"/>
                        <path d="M114 46.774H113V47.774H114V46.774Z" fill="#3F1F78"/>
                        <path d="M115 46.7808H114V47.7808H115V46.7808Z" fill="#3F1F78"/>
                        <path d="M116 46.7877H115V47.7877H116V46.7877Z" fill="#3F1F78"/>
                        <path d="M117 46.7945H116V47.7945H117V46.7945Z" fill="#3F1F78"/>
                        <path d="M118 46.8014H117V47.8014H118V46.8014Z" fill="#3F1F78"/>
                        <path d="M119 46.8082H118V47.8082H119V46.8082Z" fill="#3F1F78"/>
                        <path d="M120 46.8151H119V47.8151H120V46.8151Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M121 46.8219H120V47.8219H121V46.8219Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M128 46.8699H127V47.8699H128V46.8699Z" fill="#402078" fill-opacity="0.627451"/>
                        <path d="M129 46.8767H128V47.8767H129V46.8767Z" fill="#3F1F78"/>
                        <path d="M130 46.8836H129V47.8836H130V46.8836Z" fill="#3F1F78"/>
                        <path d="M131 46.8904H130V47.8904H131V46.8904Z" fill="#3F1F78"/>
                        <path d="M132 46.8973H131V47.8973H132V46.8973Z" fill="#3F1F78"/>
                        <path d="M133 46.9041H132V47.9041H133V46.9041Z" fill="#3F1F78"/>
                        <path d="M134 46.911H133V47.911H134V46.911Z" fill="#3F1F78"/>
                        <path d="M135 46.9178H134V47.9178H135V46.9178Z" fill="#3F1F78"/>
                        <path d="M136 46.9247H135V47.9247H136V46.9247Z" fill="#3F1F78"/>
                        <path d="M137 46.9315H136V47.9315H137V46.9315Z" fill="#3F1F78"/>
                        <path d="M138 46.9384H137V47.9384H138V46.9384Z" fill="#3F1F78"/>
                        <path d="M139 46.9452H138V47.9452H139V46.9452Z" fill="#3F1F78"/>
                        <path d="M140 46.9521H139V47.9521H140V46.9521Z" fill="#3F1F78"/>
                        <path d="M141 46.9589H140V47.9589H141V46.9589Z" fill="#3F1F78"/>
                        <path d="M142 46.9658H141V47.9658H142V46.9658Z" fill="#3F1F78"/>
                        <path d="M143 46.9726H142V47.9726H143V46.9726Z" fill="#3F1F78"/>
                        <path d="M144 46.9795H143V47.9795H144V46.9795Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M2 47.0069H1V48.0069H2V47.0069Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M3 47.0137H2V48.0137H3V47.0137Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M4 47.0205H3V48.0205H4V47.0205Z" fill="#3F1F78"/>
                        <path d="M5 47.0274H4V48.0274H5V47.0274Z" fill="#3F1F78"/>
                        <path d="M6 47.0342H5V48.0342H6V47.0342Z" fill="#3F1F78"/>
                        <path d="M7 47.0411H6V48.0411H7V47.0411Z" fill="#3E2077" fill-opacity="0.560784"/>
                        <path d="M19 47.1233H18V48.1233H19V47.1233Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M20 47.1301H19V48.1301H20V47.1301Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M21 47.137H20V48.137H21V47.137Z" fill="#3F1F78"/>
                        <path d="M22 47.1438H21V48.1438H22V47.1438Z" fill="#3F1F78"/>
                        <path d="M23 47.1507H22V48.1507H23V47.1507Z" fill="#3F1F78"/>
                        <path d="M24 47.1575H23V48.1575H24V47.1575Z" fill="#3F1F78"/>
                        <path d="M25 47.1644H24V48.1644H25V47.1644Z" fill="#3F1F78"/>
                        <path d="M26 47.1712H25V48.1712H26V47.1712Z" fill="#3F1F78"/>
                        <path d="M27 47.1781H26V48.1781H27V47.1781Z" fill="#3F1F78"/>
                        <path d="M28 47.1849H27V48.1849H28V47.1849Z" fill="#3F1F78"/>
                        <path d="M29 47.1918H28V48.1918H29V47.1918Z" fill="#3F1F78"/>
                        <path d="M30 47.1986H29V48.1986H30V47.1986Z" fill="#3F1F78"/>
                        <path d="M31 47.2055H30V48.2055H31V47.2055Z" fill="#3F1F78"/>
                        <path d="M32 47.2123H31V48.2123H32V47.2123Z" fill="#3F1F78"/>
                        <path d="M33 47.2192H32V48.2192H33V47.2192Z" fill="#3F1F78"/>
                        <path d="M34 47.226H33V48.226H34V47.226Z" fill="#3F1F78"/>
                        <path d="M35 47.2329H34V48.2329H35V47.2329Z" fill="#3F1F78"/>
                        <path d="M36 47.2397H35V48.2397H36V47.2397Z" fill="#3F1F78"/>
                        <path d="M37 47.2466H36V48.2466H37V47.2466Z" fill="#3F1F78"/>
                        <path d="M38 47.2534H37V48.2534H38V47.2534Z" fill="#3F1F78"/>
                        <path d="M39 47.2603H38V48.2603H39V47.2603Z" fill="#3F1F78"/>
                        <path d="M40 47.2671H39V48.2671H40V47.2671Z" fill="#3F1F78"/>
                        <path d="M41 47.274H40V48.274H41V47.274Z" fill="#3F1F78"/>
                        <path d="M42 47.2808H41V48.2808H42V47.2808Z" fill="#3F1F78"/>
                        <path d="M43 47.2877H42V48.2877H43V47.2877Z" fill="#3F1F78"/>
                        <path d="M44 47.2945H43V48.2945H44V47.2945Z" fill="#3F1F78"/>
                        <path d="M45 47.3014H44V48.3014H45V47.3014Z" fill="#3F1F78"/>
                        <path d="M46 47.3082H45V48.3082H46V47.3082Z" fill="#3F1F78"/>
                        <path d="M47 47.3151H46V48.3151H47V47.3151Z" fill="#3F1F78"/>
                        <path d="M48 47.3219H47V48.3219H48V47.3219Z" fill="#3F1F78"/>
                        <path d="M49 47.3288H48V48.3288H49V47.3288Z" fill="#3F1F78"/>
                        <path d="M50 47.3356H49V48.3356H50V47.3356Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M58 47.3904H57V48.3904H58V47.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 47.3973H58V48.3973H59V47.3973Z" fill="#3F1F78"/>
                        <path d="M60 47.4041H59V48.4041H60V47.4041Z" fill="#3F1F78"/>
                        <path d="M61 47.411H60V48.411H61V47.411Z" fill="#3F1F78"/>
                        <path d="M62 47.4178H61V48.4178H62V47.4178Z" fill="#3F1F78"/>
                        <path d="M63 47.4247H62V48.4247H63V47.4247Z" fill="#3F1F78"/>
                        <path d="M64 47.4315H63V48.4315H64V47.4315Z" fill="#3F1F78"/>
                        <path d="M65 47.4384H64V48.4384H65V47.4384Z" fill="#3F1F78"/>
                        <path d="M66 47.4452H65V48.4452H66V47.4452Z" fill="#3F1F78"/>
                        <path d="M67 47.4521H66V48.4521H67V47.4521Z" fill="#3F1F78"/>
                        <path d="M68 47.4589H67V48.4589H68V47.4589Z" fill="#3F1F78"/>
                        <path d="M69 47.4658H68V48.4658H69V47.4658Z" fill="#3F1F78"/>
                        <path d="M70 47.4726H69V48.4726H70V47.4726Z" fill="#3F1F78"/>
                        <path d="M71 47.4795H70V48.4795H71V47.4795Z" fill="#3F1F78"/>
                        <path d="M72 47.4863H71V48.4863H72V47.4863Z" fill="#3F1F78"/>
                        <path d="M73 47.4931H72V48.4931H73V47.4931Z" fill="#3F1F78"/>
                        <path d="M74 47.5H73V48.5H74V47.5Z" fill="#3F1F78"/>
                        <path d="M75 47.5069H74V48.5069H75V47.5069Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M80 47.5411H79V48.5411H80V47.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 47.5479H80V48.5479H81V47.5479Z" fill="#3F1F78"/>
                        <path d="M82 47.5548H81V48.5548H82V47.5548Z" fill="#3F1F78"/>
                        <path d="M83 47.5616H82V48.5616H83V47.5616Z" fill="#3F1F78"/>
                        <path d="M84 47.5685H83V48.5685H84V47.5685Z" fill="#3F1F78"/>
                        <path d="M85 47.5753H84V48.5753H85V47.5753Z" fill="#3F1F78"/>
                        <path d="M86 47.5822H85V48.5822H86V47.5822Z" fill="#3F1F78"/>
                        <path d="M87 47.589H86V48.589H87V47.589Z" fill="#3F1F78"/>
                        <path d="M88 47.5959H87V48.5959H88V47.5959Z" fill="#3F1F78"/>
                        <path d="M89 47.6027H88V48.6027H89V47.6027Z" fill="#3F1F78"/>
                        <path d="M90 47.6096H89V48.6096H90V47.6096Z" fill="#3F1F78"/>
                        <path d="M91 47.6164H90V48.6164H91V47.6164Z" fill="#3F1F78"/>
                        <path d="M92 47.6233H91V48.6233H92V47.6233Z" fill="#3F1F78"/>
                        <path d="M93 47.6301H92V48.6301H93V47.6301Z" fill="#3F1F78"/>
                        <path d="M94 47.637H93V48.637H94V47.637Z" fill="#3F1F78"/>
                        <path d="M95 47.6438H94V48.6438H95V47.6438Z" fill="#3F1F78"/>
                        <path d="M96 47.6507H95V48.6507H96V47.6507Z" fill="#3F1F78"/>
                        <path d="M97 47.6575H96V48.6575H97V47.6575Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M98 47.6644H97V48.6644H98V47.6644Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M103 47.6986H102V48.6986H103V47.6986Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M104 47.7055H103V48.7055H104V47.7055Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M105 47.7123H104V48.7123H105V47.7123Z" fill="#3F1F78"/>
                        <path d="M106 47.7192H105V48.7192H106V47.7192Z" fill="#3F1F78"/>
                        <path d="M107 47.726H106V48.726H107V47.726Z" fill="#3F1F78"/>
                        <path d="M108 47.7329H107V48.7329H108V47.7329Z" fill="#3F1F78"/>
                        <path d="M109 47.7397H108V48.7397H109V47.7397Z" fill="#3F1F78"/>
                        <path d="M110 47.7466H109V48.7466H110V47.7466Z" fill="#3F1F78"/>
                        <path d="M111 47.7534H110V48.7534H111V47.7534Z" fill="#3F1F78"/>
                        <path d="M112 47.7603H111V48.7603H112V47.7603Z" fill="#3F1F78"/>
                        <path d="M113 47.7671H112V48.7671H113V47.7671Z" fill="#3F1F78"/>
                        <path d="M114 47.774H113V48.774H114V47.774Z" fill="#3F1F78"/>
                        <path d="M115 47.7808H114V48.7808H115V47.7808Z" fill="#3F1F78"/>
                        <path d="M116 47.7877H115V48.7877H116V47.7877Z" fill="#3F1F78"/>
                        <path d="M117 47.7945H116V48.7945H117V47.7945Z" fill="#3F1F78"/>
                        <path d="M118 47.8014H117V48.8014H118V47.8014Z" fill="#3F1F78"/>
                        <path d="M119 47.8082H118V48.8082H119V47.8082Z" fill="#3F1F78"/>
                        <path d="M120 47.8151H119V48.8151H120V47.8151Z" fill="#3F1F78"/>
                        <path d="M121 47.8219H120V48.8219H121V47.8219Z" fill="#3F1F78"/>
                        <path d="M122 47.8288H121V48.8288H122V47.8288Z" fill="#401F78" fill-opacity="0.74902"/>
                        <path d="M123 47.8356H122V48.8356H123V47.8356Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M128 47.8699H127V48.8699H128V47.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 47.8767H128V48.8767H129V47.8767Z" fill="#3F1F78"/>
                        <path d="M130 47.8836H129V48.8836H130V47.8836Z" fill="#3F1F78"/>
                        <path d="M131 47.8904H130V48.8904H131V47.8904Z" fill="#3F1F78"/>
                        <path d="M132 47.8973H131V48.8973H132V47.8973Z" fill="#3F1F78"/>
                        <path d="M133 47.9041H132V48.9041H133V47.9041Z" fill="#3F1F78"/>
                        <path d="M134 47.911H133V48.911H134V47.911Z" fill="#3F1F78"/>
                        <path d="M135 47.9178H134V48.9178H135V47.9178Z" fill="#3F1F78"/>
                        <path d="M136 47.9247H135V48.9247H136V47.9247Z" fill="#3F1F78"/>
                        <path d="M137 47.9315H136V48.9315H137V47.9315Z" fill="#3F1F78"/>
                        <path d="M138 47.9384H137V48.9384H138V47.9384Z" fill="#3F1F78"/>
                        <path d="M139 47.9452H138V48.9452H139V47.9452Z" fill="#3F1F78"/>
                        <path d="M140 47.9521H139V48.9521H140V47.9521Z" fill="#3F1F78"/>
                        <path d="M141 47.9589H140V48.9589H141V47.9589Z" fill="#3F1F78"/>
                        <path d="M142 47.9658H141V48.9658H142V47.9658Z" fill="#3F1F78"/>
                        <path d="M143 47.9726H142V48.9726H143V47.9726Z" fill="#3F1F78"/>
                        <path d="M144 47.9795H143V48.9795H144V47.9795Z" fill="#3F1F78"/>
                        <path d="M145 47.9863H144V48.9863H145V47.9863Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M3 48.0137H2V49.0137H3V48.0137Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M4 48.0205H3V49.0205H4V48.0205Z" fill="#3F1F78"/>
                        <path d="M5 48.0274H4V49.0274H5V48.0274Z" fill="#3F1F78"/>
                        <path d="M6 48.0342H5V49.0342H6V48.0342Z" fill="#3F1F78"/>
                        <path d="M7 48.0411H6V49.0411H7V48.0411Z" fill="#3F1F78"/>
                        <path d="M8 48.0479H7V49.0479H8V48.0479Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M19 48.1233H18V49.1233H19V48.1233Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M20 48.1301H19V49.1301H20V48.1301Z" fill="#3F1F78"/>
                        <path d="M21 48.137H20V49.137H21V48.137Z" fill="#3F1F78"/>
                        <path d="M22 48.1438H21V49.1438H22V48.1438Z" fill="#3F1F78"/>
                        <path d="M23 48.1507H22V49.1507H23V48.1507Z" fill="#3F1F78"/>
                        <path d="M24 48.1575H23V49.1575H24V48.1575Z" fill="#3F1F78"/>
                        <path d="M25 48.1644H24V49.1644H25V48.1644Z" fill="#3F1F78"/>
                        <path d="M26 48.1712H25V49.1712H26V48.1712Z" fill="#3F1F78"/>
                        <path d="M27 48.1781H26V49.1781H27V48.1781Z" fill="#3F1F78"/>
                        <path d="M28 48.1849H27V49.1849H28V48.1849Z" fill="#3F1F78"/>
                        <path d="M29 48.1918H28V49.1918H29V48.1918Z" fill="#3F1F78"/>
                        <path d="M30 48.1986H29V49.1986H30V48.1986Z" fill="#3F1F78"/>
                        <path d="M31 48.2055H30V49.2055H31V48.2055Z" fill="#3F1F78"/>
                        <path d="M32 48.2123H31V49.2123H32V48.2123Z" fill="#3F1F78"/>
                        <path d="M33 48.2192H32V49.2192H33V48.2192Z" fill="#3F1F78"/>
                        <path d="M34 48.226H33V49.226H34V48.226Z" fill="#3F1F78"/>
                        <path d="M35 48.2329H34V49.2329H35V48.2329Z" fill="#3F1F78"/>
                        <path d="M36 48.2397H35V49.2397H36V48.2397Z" fill="#3F1F78"/>
                        <path d="M37 48.2466H36V49.2466H37V48.2466Z" fill="#3F1F78"/>
                        <path d="M38 48.2534H37V49.2534H38V48.2534Z" fill="#3F1F78"/>
                        <path d="M39 48.2603H38V49.2603H39V48.2603Z" fill="#3F1F78"/>
                        <path d="M40 48.2671H39V49.2671H40V48.2671Z" fill="#3F1F78"/>
                        <path d="M41 48.274H40V49.274H41V48.274Z" fill="#3F1F78"/>
                        <path d="M42 48.2808H41V49.2808H42V48.2808Z" fill="#3F1F78"/>
                        <path d="M43 48.2877H42V49.2877H43V48.2877Z" fill="#3F1F78"/>
                        <path d="M44 48.2945H43V49.2945H44V48.2945Z" fill="#3F1F78"/>
                        <path d="M45 48.3014H44V49.3014H45V48.3014Z" fill="#3F1F78"/>
                        <path d="M46 48.3082H45V49.3082H46V48.3082Z" fill="#3F1F78"/>
                        <path d="M47 48.3151H46V49.3151H47V48.3151Z" fill="#3F1F78"/>
                        <path d="M48 48.3219H47V49.3219H48V48.3219Z" fill="#3F1F78"/>
                        <path d="M49 48.3288H48V49.3288H49V48.3288Z" fill="#3F1F78"/>
                        <path d="M50 48.3356H49V49.3356H50V48.3356Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M51 48.3425H50V49.3425H51V48.3425Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M58 48.3904H57V49.3904H58V48.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 48.3973H58V49.3973H59V48.3973Z" fill="#3F1F78"/>
                        <path d="M60 48.4041H59V49.4041H60V48.4041Z" fill="#3F1F78"/>
                        <path d="M61 48.411H60V49.411H61V48.411Z" fill="#3F1F78"/>
                        <path d="M62 48.4178H61V49.4178H62V48.4178Z" fill="#3F1F78"/>
                        <path d="M63 48.4247H62V49.4247H63V48.4247Z" fill="#3F1F78"/>
                        <path d="M64 48.4315H63V49.4315H64V48.4315Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M65 48.4384H64V49.4384H65V48.4384Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M66 48.4452H65V49.4452H66V48.4452Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M67 48.4521H66V49.4521H67V48.4521Z" fill="#3F1F78"/>
                        <path d="M68 48.4589H67V49.4589H68V48.4589Z" fill="#3F1F78"/>
                        <path d="M69 48.4658H68V49.4658H69V48.4658Z" fill="#3F1F78"/>
                        <path d="M70 48.4726H69V49.4726H70V48.4726Z" fill="#3F1F78"/>
                        <path d="M71 48.4795H70V49.4795H71V48.4795Z" fill="#3F1F78"/>
                        <path d="M72 48.4863H71V49.4863H72V48.4863Z" fill="#3F1F78"/>
                        <path d="M73 48.4931H72V49.4931H73V48.4931Z" fill="#3F1F78"/>
                        <path d="M74 48.5H73V49.5H74V48.5Z" fill="#3F1F78"/>
                        <path d="M75 48.5069H74V49.5069H75V48.5069Z" fill="#3F1F78"/>
                        <path d="M76 48.5137H75V49.5137H76V48.5137Z" fill="#402076" fill-opacity="0.439216"/>
                        <path d="M80 48.5411H79V49.5411H80V48.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 48.5479H80V49.5479H81V48.5479Z" fill="#3F1F78"/>
                        <path d="M82 48.5548H81V49.5548H82V48.5548Z" fill="#3F1F78"/>
                        <path d="M83 48.5616H82V49.5616H83V48.5616Z" fill="#3F1F78"/>
                        <path d="M84 48.5685H83V49.5685H84V48.5685Z" fill="#3F1F78"/>
                        <path d="M85 48.5753H84V49.5753H85V48.5753Z" fill="#3F1F78"/>
                        <path d="M86 48.5822H85V49.5822H86V48.5822Z" fill="#3F1F78"/>
                        <path d="M87 48.589H86V49.589H87V48.589Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M88 48.5959H87V49.5959H88V48.5959Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M89 48.6027H88V49.6027H89V48.6027Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M90 48.6096H89V49.6096H90V48.6096Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M91 48.6164H90V49.6164H91V48.6164Z" fill="#3F1F78"/>
                        <path d="M92 48.6233H91V49.6233H92V48.6233Z" fill="#3F1F78"/>
                        <path d="M93 48.6301H92V49.6301H93V48.6301Z" fill="#3F1F78"/>
                        <path d="M94 48.637H93V49.637H94V48.637Z" fill="#3F1F78"/>
                        <path d="M95 48.6438H94V49.6438H95V48.6438Z" fill="#3F1F78"/>
                        <path d="M96 48.6507H95V49.6507H96V48.6507Z" fill="#3F1F78"/>
                        <path d="M97 48.6575H96V49.6575H97V48.6575Z" fill="#3F1F78"/>
                        <path d="M98 48.6644H97V49.6644H98V48.6644Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M103 48.6986H102V49.6986H103V48.6986Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M104 48.7055H103V49.7055H104V48.7055Z" fill="#3F1F78"/>
                        <path d="M105 48.7123H104V49.7123H105V48.7123Z" fill="#3F1F78"/>
                        <path d="M106 48.7192H105V49.7192H106V48.7192Z" fill="#3F1F78"/>
                        <path d="M107 48.726H106V49.726H107V48.726Z" fill="#3F1F78"/>
                        <path d="M108 48.7329H107V49.7329H108V48.7329Z" fill="#3F1F78"/>
                        <path d="M109 48.7397H108V49.7397H109V48.7397Z" fill="#3F1F78"/>
                        <path d="M110 48.7466H109V49.7466H110V48.7466Z" fill="#3F1F78"/>
                        <path d="M111 48.7534H110V49.7534H111V48.7534Z" fill="#3F1F78"/>
                        <path d="M112 48.7603H111V49.7603H112V48.7603Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M113 48.7671H112V49.7671H113V48.7671Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M114 48.774H113V49.774H114V48.774Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M115 48.7808H114V49.7808H115V48.7808Z" fill="#3F1F78"/>
                        <path d="M116 48.7877H115V49.7877H116V48.7877Z" fill="#3F1F78"/>
                        <path d="M117 48.7945H116V49.7945H117V48.7945Z" fill="#3F1F78"/>
                        <path d="M118 48.8014H117V49.8014H118V48.8014Z" fill="#3F1F78"/>
                        <path d="M119 48.8082H118V49.8082H119V48.8082Z" fill="#3F1F78"/>
                        <path d="M120 48.8151H119V49.8151H120V48.8151Z" fill="#3F1F78"/>
                        <path d="M121 48.8219H120V49.8219H121V48.8219Z" fill="#3F1F78"/>
                        <path d="M122 48.8288H121V49.8288H122V48.8288Z" fill="#3F1F78"/>
                        <path d="M123 48.8356H122V49.8356H123V48.8356Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M128 48.8699H127V49.8699H128V48.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 48.8767H128V49.8767H129V48.8767Z" fill="#3F1F78"/>
                        <path d="M130 48.8836H129V49.8836H130V48.8836Z" fill="#3F1F78"/>
                        <path d="M131 48.8904H130V49.8904H131V48.8904Z" fill="#3F1F78"/>
                        <path d="M132 48.8973H131V49.8973H132V48.8973Z" fill="#3F1F78"/>
                        <path d="M133 48.9041H132V49.9041H133V48.9041Z" fill="#3F1F78"/>
                        <path d="M134 48.911H133V49.911H134V48.911Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M135 48.9178H134V49.9178H135V48.9178Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M136 48.9247H135V49.9247H136V48.9247Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M137 48.9315H136V49.9315H137V48.9315Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M138 48.9384H137V49.9384H138V48.9384Z" fill="#3F1F78"/>
                        <path d="M139 48.9452H138V49.9452H139V48.9452Z" fill="#3F1F78"/>
                        <path d="M140 48.9521H139V49.9521H140V48.9521Z" fill="#3F1F78"/>
                        <path d="M141 48.9589H140V49.9589H141V48.9589Z" fill="#3F1F78"/>
                        <path d="M142 48.9658H141V49.9658H142V48.9658Z" fill="#3F1F78"/>
                        <path d="M143 48.9726H142V49.9726H143V48.9726Z" fill="#3F1F78"/>
                        <path d="M144 48.9795H143V49.9795H144V48.9795Z" fill="#3F1F78"/>
                        <path d="M145 48.9863H144V49.9863H145V48.9863Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M4 49.0205H3V50.0205H4V49.0205Z" fill="#401E78" fill-opacity="0.627451"/>
                        <path d="M5 49.0274H4V50.0274H5V49.0274Z" fill="#3F1F78"/>
                        <path d="M6 49.0342H5V50.0342H6V49.0342Z" fill="#3F1F78"/>
                        <path d="M7 49.0411H6V50.0411H7V49.0411Z" fill="#3F1F78"/>
                        <path d="M8 49.0479H7V50.0479H8V49.0479Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M9 49.0548H8V50.0548H9V49.0548Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M18 49.1164H17V50.1164H18V49.1164Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M19 49.1233H18V50.1233H19V49.1233Z" fill="#3F1F78"/>
                        <path d="M20 49.1301H19V50.1301H20V49.1301Z" fill="#3F1F78"/>
                        <path d="M21 49.137H20V50.137H21V49.137Z" fill="#3F1F78"/>
                        <path d="M22 49.1438H21V50.1438H22V49.1438Z" fill="#3F1F78"/>
                        <path d="M23 49.1507H22V50.1507H23V49.1507Z" fill="#3F1F78"/>
                        <path d="M24 49.1575H23V50.1575H24V49.1575Z" fill="#3F1F78"/>
                        <path d="M25 49.1644H24V50.1644H25V49.1644Z" fill="#3F1F78"/>
                        <path d="M26 49.1712H25V50.1712H26V49.1712Z" fill="#3F1F78"/>
                        <path d="M27 49.1781H26V50.1781H27V49.1781Z" fill="#3F1F78"/>
                        <path d="M28 49.1849H27V50.1849H28V49.1849Z" fill="#3F1F78"/>
                        <path d="M29 49.1918H28V50.1918H29V49.1918Z" fill="#3F1F78"/>
                        <path d="M30 49.1986H29V50.1986H30V49.1986Z" fill="#3F1F78"/>
                        <path d="M31 49.2055H30V50.2055H31V49.2055Z" fill="#3F1F78"/>
                        <path d="M32 49.2123H31V50.2123H32V49.2123Z" fill="#3F1F78"/>
                        <path d="M33 49.2192H32V50.2192H33V49.2192Z" fill="#3F1F78"/>
                        <path d="M34 49.226H33V50.226H34V49.226Z" fill="#3F1F78"/>
                        <path d="M35 49.2329H34V50.2329H35V49.2329Z" fill="#3F1F78"/>
                        <path d="M36 49.2397H35V50.2397H36V49.2397Z" fill="#3F1F78"/>
                        <path d="M37 49.2466H36V50.2466H37V49.2466Z" fill="#3F1F78"/>
                        <path d="M38 49.2534H37V50.2534H38V49.2534Z" fill="#3F1F78"/>
                        <path d="M39 49.2603H38V50.2603H39V49.2603Z" fill="#3F1F78"/>
                        <path d="M40 49.2671H39V50.2671H40V49.2671Z" fill="#3F1F78"/>
                        <path d="M41 49.274H40V50.274H41V49.274Z" fill="#3F1F78"/>
                        <path d="M42 49.2808H41V50.2808H42V49.2808Z" fill="#3F1F78"/>
                        <path d="M43 49.2877H42V50.2877H43V49.2877Z" fill="#3F1F78"/>
                        <path d="M44 49.2945H43V50.2945H44V49.2945Z" fill="#3F1F78"/>
                        <path d="M45 49.3014H44V50.3014H45V49.3014Z" fill="#3F1F78"/>
                        <path d="M46 49.3082H45V50.3082H46V49.3082Z" fill="#3F1F78"/>
                        <path d="M47 49.3151H46V50.3151H47V49.3151Z" fill="#3F1F78"/>
                        <path d="M48 49.3219H47V50.3219H48V49.3219Z" fill="#3F1F78"/>
                        <path d="M49 49.3288H48V50.3288H49V49.3288Z" fill="#3F1F78"/>
                        <path d="M50 49.3356H49V50.3356H50V49.3356Z" fill="#3F1F78"/>
                        <path d="M51 49.3425H50V50.3425H51V49.3425Z" fill="#401E78" fill-opacity="0.498039"/>
                        <path d="M58 49.3904H57V50.3904H58V49.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 49.3973H58V50.3973H59V49.3973Z" fill="#3F1F78"/>
                        <path d="M60 49.4041H59V50.4041H60V49.4041Z" fill="#3F1F78"/>
                        <path d="M61 49.411H60V50.411H61V49.411Z" fill="#3F1F78"/>
                        <path d="M62 49.4178H61V50.4178H62V49.4178Z" fill="#3F1F78"/>
                        <path d="M63 49.4247H62V50.4247H63V49.4247Z" fill="#3F1F78"/>
                        <path d="M64 49.4315H63V50.4315H64V49.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M68 49.4589H67V50.4589H68V49.4589Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M69 49.4658H68V50.4658H69V49.4658Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M70 49.4726H69V50.4726H70V49.4726Z" fill="#3F1F78"/>
                        <path d="M71 49.4795H70V50.4795H71V49.4795Z" fill="#3F1F78"/>
                        <path d="M72 49.4863H71V50.4863H72V49.4863Z" fill="#3F1F78"/>
                        <path d="M73 49.4931H72V50.4931H73V49.4931Z" fill="#3F1F78"/>
                        <path d="M74 49.5H73V50.5H74V49.5Z" fill="#3F1F78"/>
                        <path d="M75 49.5069H74V50.5069H75V49.5069Z" fill="#3F1F78"/>
                        <path d="M76 49.5137H75V50.5137H76V49.5137Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M77 49.5205H76V50.5205H77V49.5205Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M80 49.5411H79V50.5411H80V49.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 49.5479H80V50.5479H81V49.5479Z" fill="#3F1F78"/>
                        <path d="M82 49.5548H81V50.5548H82V49.5548Z" fill="#3F1F78"/>
                        <path d="M83 49.5616H82V50.5616H83V49.5616Z" fill="#3F1F78"/>
                        <path d="M84 49.5685H83V50.5685H84V49.5685Z" fill="#3F1F78"/>
                        <path d="M85 49.5753H84V50.5753H85V49.5753Z" fill="#3F1F78"/>
                        <path d="M86 49.5822H85V50.5822H86V49.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M91 49.6164H90V50.6164H91V49.6164Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M92 49.6233H91V50.6233H92V49.6233Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M93 49.6301H92V50.6301H93V49.6301Z" fill="#3F1F78"/>
                        <path d="M94 49.637H93V50.637H94V49.637Z" fill="#3F1F78"/>
                        <path d="M95 49.6438H94V50.6438H95V49.6438Z" fill="#3F1F78"/>
                        <path d="M96 49.6507H95V50.6507H96V49.6507Z" fill="#3F1F78"/>
                        <path d="M97 49.6575H96V50.6575H97V49.6575Z" fill="#3F1F78"/>
                        <path d="M98 49.6644H97V50.6644H98V49.6644Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M102 49.6918H101V50.6918H102V49.6918Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M103 49.6986H102V50.6986H103V49.6986Z" fill="#3F1F78"/>
                        <path d="M104 49.7055H103V50.7055H104V49.7055Z" fill="#3F1F78"/>
                        <path d="M105 49.7123H104V50.7123H105V49.7123Z" fill="#3F1F78"/>
                        <path d="M106 49.7192H105V50.7192H106V49.7192Z" fill="#3F1F78"/>
                        <path d="M107 49.726H106V50.726H107V49.726Z" fill="#3F1F78"/>
                        <path d="M108 49.7329H107V50.7329H108V49.7329Z" fill="#3F1F78"/>
                        <path d="M109 49.7397H108V50.7397H109V49.7397Z" fill="#3F1F78"/>
                        <path d="M110 49.7466H109V50.7466H110V49.7466Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M111 49.7534H110V50.7534H111V49.7534Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M115 49.7808H114V50.7808H115V49.7808Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M116 49.7877H115V50.7877H116V49.7877Z" fill="#401E78" fill-opacity="0.623529"/>
                        <path d="M117 49.7945H116V50.7945H117V49.7945Z" fill="#3F1F78"/>
                        <path d="M118 49.8014H117V50.8014H118V49.8014Z" fill="#3F1F78"/>
                        <path d="M119 49.8082H118V50.8082H119V49.8082Z" fill="#3F1F78"/>
                        <path d="M120 49.8151H119V50.8151H120V49.8151Z" fill="#3F1F78"/>
                        <path d="M121 49.8219H120V50.8219H121V49.8219Z" fill="#3F1F78"/>
                        <path d="M122 49.8288H121V50.8288H122V49.8288Z" fill="#3F1F78"/>
                        <path d="M123 49.8356H122V50.8356H123V49.8356Z" fill="#3F1F78"/>
                        <path d="M124 49.8425H123V50.8425H124V49.8425Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M128 49.8699H127V50.8699H128V49.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 49.8767H128V50.8767H129V49.8767Z" fill="#3F1F78"/>
                        <path d="M130 49.8836H129V50.8836H130V49.8836Z" fill="#3F1F78"/>
                        <path d="M131 49.8904H130V50.8904H131V49.8904Z" fill="#3F1F78"/>
                        <path d="M132 49.8973H131V50.8973H132V49.8973Z" fill="#3F1F78"/>
                        <path d="M133 49.9041H132V50.9041H133V49.9041Z" fill="#3F1F78"/>
                        <path d="M134 49.911H133V50.911H134V49.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M138 49.9384H137V50.9384H138V49.9384Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M139 49.9452H138V50.9452H139V49.9452Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M140 49.9521H139V50.9521H140V49.9521Z" fill="#3F1F78"/>
                        <path d="M141 49.9589H140V50.9589H141V49.9589Z" fill="#3F1F78"/>
                        <path d="M142 49.9658H141V50.9658H142V49.9658Z" fill="#3F1F78"/>
                        <path d="M143 49.9726H142V50.9726H143V49.9726Z" fill="#3F1F78"/>
                        <path d="M144 49.9795H143V50.9795H144V49.9795Z" fill="#3F1F78"/>
                        <path d="M145 49.9863H144V50.9863H145V49.9863Z" fill="#3F1F78"/>
                        <path d="M146 49.9931H145V50.9931H146V49.9931Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M4 50.0205H3V51.0205H4V50.0205Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M5 50.0274H4V51.0274H5V50.0274Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M6 50.0342H5V51.0342H6V50.0342Z" fill="#3F1F78"/>
                        <path d="M7 50.0411H6V51.0411H7V50.0411Z" fill="#3F1F78"/>
                        <path d="M8 50.0479H7V51.0479H8V50.0479Z" fill="#3F1F78"/>
                        <path d="M9 50.0548H8V51.0548H9V50.0548Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M18 50.1164H17V51.1164H18V50.1164Z" fill="#402079" fill-opacity="0.313726"/>
                        <path d="M19 50.1233H18V51.1233H19V50.1233Z" fill="#3F1F78"/>
                        <path d="M20 50.1301H19V51.1301H20V50.1301Z" fill="#3F1F78"/>
                        <path d="M21 50.137H20V51.137H21V50.137Z" fill="#3F1F78"/>
                        <path d="M22 50.1438H21V51.1438H22V50.1438Z" fill="#3F1F78"/>
                        <path d="M23 50.1507H22V51.1507H23V50.1507Z" fill="#3F1F78"/>
                        <path d="M24 50.1575H23V51.1575H24V50.1575Z" fill="#3F1F78"/>
                        <path d="M25 50.1644H24V51.1644H25V50.1644Z" fill="#3F1F78"/>
                        <path d="M26 50.1712H25V51.1712H26V50.1712Z" fill="#3F1F78"/>
                        <path d="M27 50.1781H26V51.1781H27V50.1781Z" fill="#3F1F78"/>
                        <path d="M28 50.1849H27V51.1849H28V50.1849Z" fill="#3F1F78"/>
                        <path d="M29 50.1918H28V51.1918H29V50.1918Z" fill="#3F1F78"/>
                        <path d="M30 50.1986H29V51.1986H30V50.1986Z" fill="#3F1F78"/>
                        <path d="M31 50.2055H30V51.2055H31V50.2055Z" fill="#3F1F78"/>
                        <path d="M32 50.2123H31V51.2123H32V50.2123Z" fill="#3F1F78"/>
                        <path d="M33 50.2192H32V51.2192H33V50.2192Z" fill="#3F1F78"/>
                        <path d="M34 50.226H33V51.226H34V50.226Z" fill="#3F1F78"/>
                        <path d="M35 50.2329H34V51.2329H35V50.2329Z" fill="#3F1F78"/>
                        <path d="M36 50.2397H35V51.2397H36V50.2397Z" fill="#3F1F78"/>
                        <path d="M37 50.2466H36V51.2466H37V50.2466Z" fill="#3F1F78"/>
                        <path d="M38 50.2534H37V51.2534H38V50.2534Z" fill="#3F1F78"/>
                        <path d="M39 50.2603H38V51.2603H39V50.2603Z" fill="#3F1F78"/>
                        <path d="M40 50.2671H39V51.2671H40V50.2671Z" fill="#3F1F78"/>
                        <path d="M41 50.274H40V51.274H41V50.274Z" fill="#3F1F78"/>
                        <path d="M42 50.2808H41V51.2808H42V50.2808Z" fill="#3F1F78"/>
                        <path d="M43 50.2877H42V51.2877H43V50.2877Z" fill="#3F1F78"/>
                        <path d="M44 50.2945H43V51.2945H44V50.2945Z" fill="#3F1F78"/>
                        <path d="M45 50.3014H44V51.3014H45V50.3014Z" fill="#3F1F78"/>
                        <path d="M46 50.3082H45V51.3082H46V50.3082Z" fill="#3F1F78"/>
                        <path d="M47 50.3151H46V51.3151H47V50.3151Z" fill="#3F1F78"/>
                        <path d="M48 50.3219H47V51.3219H48V50.3219Z" fill="#3F1F78"/>
                        <path d="M49 50.3288H48V51.3288H49V50.3288Z" fill="#3F1F78"/>
                        <path d="M50 50.3356H49V51.3356H50V50.3356Z" fill="#3F1F78"/>
                        <path d="M51 50.3425H50V51.3425H51V50.3425Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M58 50.3904H57V51.3904H58V50.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 50.3973H58V51.3973H59V50.3973Z" fill="#3F1F78"/>
                        <path d="M60 50.4041H59V51.4041H60V50.4041Z" fill="#3F1F78"/>
                        <path d="M61 50.411H60V51.411H61V50.411Z" fill="#3F1F78"/>
                        <path d="M62 50.4178H61V51.4178H62V50.4178Z" fill="#3F1F78"/>
                        <path d="M63 50.4247H62V51.4247H63V50.4247Z" fill="#3F1F78"/>
                        <path d="M64 50.4315H63V51.4315H64V50.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M69 50.4658H68V51.4658H69V50.4658Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M70 50.4726H69V51.4726H70V50.4726Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M71 50.4795H70V51.4795H71V50.4795Z" fill="#3F1F78"/>
                        <path d="M72 50.4863H71V51.4863H72V50.4863Z" fill="#3F1F78"/>
                        <path d="M73 50.4931H72V51.4931H73V50.4931Z" fill="#3F1F78"/>
                        <path d="M74 50.5H73V51.5H74V50.5Z" fill="#3F1F78"/>
                        <path d="M75 50.5069H74V51.5069H75V50.5069Z" fill="#3F1F78"/>
                        <path d="M76 50.5137H75V51.5137H76V50.5137Z" fill="#3F1F78"/>
                        <path d="M77 50.5205H76V51.5205H77V50.5205Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M80 50.5411H79V51.5411H80V50.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 50.5479H80V51.5479H81V50.5479Z" fill="#3F1F78"/>
                        <path d="M82 50.5548H81V51.5548H82V50.5548Z" fill="#3F1F78"/>
                        <path d="M83 50.5616H82V51.5616H83V50.5616Z" fill="#3F1F78"/>
                        <path d="M84 50.5685H83V51.5685H84V50.5685Z" fill="#3F1F78"/>
                        <path d="M85 50.5753H84V51.5753H85V50.5753Z" fill="#3F1F78"/>
                        <path d="M86 50.5822H85V51.5822H86V50.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M92 50.6233H91V51.6233H92V50.6233Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M93 50.6301H92V51.6301H93V50.6301Z" fill="#3F1F78"/>
                        <path d="M94 50.637H93V51.637H94V50.637Z" fill="#3F1F78"/>
                        <path d="M95 50.6438H94V51.6438H95V50.6438Z" fill="#3F1F78"/>
                        <path d="M96 50.6507H95V51.6507H96V50.6507Z" fill="#3F1F78"/>
                        <path d="M97 50.6575H96V51.6575H97V50.6575Z" fill="#3F1F78"/>
                        <path d="M98 50.6644H97V51.6644H98V50.6644Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M102 50.6918H101V51.6918H102V50.6918Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M103 50.6986H102V51.6986H103V50.6986Z" fill="#3F1F78"/>
                        <path d="M104 50.7055H103V51.7055H104V50.7055Z" fill="#3F1F78"/>
                        <path d="M105 50.7123H104V51.7123H105V50.7123Z" fill="#3F1F78"/>
                        <path d="M106 50.7192H105V51.7192H106V50.7192Z" fill="#3F1F78"/>
                        <path d="M107 50.726H106V51.726H107V50.726Z" fill="#3F1F78"/>
                        <path d="M108 50.7329H107V51.7329H108V50.7329Z" fill="#3F1F78"/>
                        <path d="M109 50.7397H108V51.7397H109V50.7397Z" fill="#3E2079" fill-opacity="0.372549"/>
                        <path d="M117 50.7945H116V51.7945H117V50.7945Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M118 50.8014H117V51.8014H118V50.8014Z" fill="#3F1F78"/>
                        <path d="M119 50.8082H118V51.8082H119V50.8082Z" fill="#3F1F78"/>
                        <path d="M120 50.8151H119V51.8151H120V50.8151Z" fill="#3F1F78"/>
                        <path d="M121 50.8219H120V51.8219H121V50.8219Z" fill="#3F1F78"/>
                        <path d="M122 50.8288H121V51.8288H122V50.8288Z" fill="#3F1F78"/>
                        <path d="M123 50.8356H122V51.8356H123V50.8356Z" fill="#3F1F78"/>
                        <path d="M124 50.8425H123V51.8425H124V50.8425Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M128 50.8699H127V51.8699H128V50.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 50.8767H128V51.8767H129V50.8767Z" fill="#3F1F78"/>
                        <path d="M130 50.8836H129V51.8836H130V50.8836Z" fill="#3F1F78"/>
                        <path d="M131 50.8904H130V51.8904H131V50.8904Z" fill="#3F1F78"/>
                        <path d="M132 50.8973H131V51.8973H132V50.8973Z" fill="#3F1F78"/>
                        <path d="M133 50.9041H132V51.9041H133V50.9041Z" fill="#3F1F78"/>
                        <path d="M134 50.911H133V51.911H134V50.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M139 50.9452H138V51.9452H139V50.9452Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M140 50.9521H139V51.9521H140V50.9521Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M141 50.9589H140V51.9589H141V50.9589Z" fill="#3F1F78"/>
                        <path d="M142 50.9658H141V51.9658H142V50.9658Z" fill="#3F1F78"/>
                        <path d="M143 50.9726H142V51.9726H143V50.9726Z" fill="#3F1F78"/>
                        <path d="M144 50.9795H143V51.9795H144V50.9795Z" fill="#3F1F78"/>
                        <path d="M145 50.9863H144V51.9863H145V50.9863Z" fill="#3F1F78"/>
                        <path d="M146 50.9931H145V51.9931H146V50.9931Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M5 51.0274H4V52.0274H5V51.0274Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M6 51.0342H5V52.0342H6V51.0342Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M7 51.0411H6V52.0411H7V51.0411Z" fill="#3F1F78"/>
                        <path d="M8 51.0479H7V52.0479H8V51.0479Z" fill="#3F1F78"/>
                        <path d="M9 51.0548H8V52.0548H9V51.0548Z" fill="#3F1F78"/>
                        <path d="M10 51.0616H9V52.0616H10V51.0616Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M18 51.1164H17V52.1164H18V51.1164Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M19 51.1233H18V52.1233H19V51.1233Z" fill="#3F1F78"/>
                        <path d="M20 51.1301H19V52.1301H20V51.1301Z" fill="#3F1F78"/>
                        <path d="M21 51.137H20V52.137H21V51.137Z" fill="#3F1F78"/>
                        <path d="M22 51.1438H21V52.1438H22V51.1438Z" fill="#3F1F78"/>
                        <path d="M23 51.1507H22V52.1507H23V51.1507Z" fill="#3F1F78"/>
                        <path d="M24 51.1575H23V52.1575H24V51.1575Z" fill="#3F1F78"/>
                        <path d="M25 51.1644H24V52.1644H25V51.1644Z" fill="#3F1F78"/>
                        <path d="M26 51.1712H25V52.1712H26V51.1712Z" fill="#3F1F78"/>
                        <path d="M27 51.1781H26V52.1781H27V51.1781Z" fill="#3F1F78"/>
                        <path d="M28 51.1849H27V52.1849H28V51.1849Z" fill="#3F1F78"/>
                        <path d="M29 51.1918H28V52.1918H29V51.1918Z" fill="#3F1F78"/>
                        <path d="M30 51.1986H29V52.1986H30V51.1986Z" fill="#3F1F78"/>
                        <path d="M31 51.2055H30V52.2055H31V51.2055Z" fill="#3F1F78"/>
                        <path d="M32 51.2123H31V52.2123H32V51.2123Z" fill="#3F1F78"/>
                        <path d="M33 51.2192H32V52.2192H33V51.2192Z" fill="#3F1F78"/>
                        <path d="M34 51.226H33V52.226H34V51.226Z" fill="#3F1F78"/>
                        <path d="M35 51.2329H34V52.2329H35V51.2329Z" fill="#3F1F78"/>
                        <path d="M36 51.2397H35V52.2397H36V51.2397Z" fill="#3F1F78"/>
                        <path d="M37 51.2466H36V52.2466H37V51.2466Z" fill="#3F1F78"/>
                        <path d="M38 51.2534H37V52.2534H38V51.2534Z" fill="#3F1F78"/>
                        <path d="M39 51.2603H38V52.2603H39V51.2603Z" fill="#3F1F78"/>
                        <path d="M40 51.2671H39V52.2671H40V51.2671Z" fill="#3F1F78"/>
                        <path d="M41 51.274H40V52.274H41V51.274Z" fill="#3F1F78"/>
                        <path d="M42 51.2808H41V52.2808H42V51.2808Z" fill="#3F1F78"/>
                        <path d="M43 51.2877H42V52.2877H43V51.2877Z" fill="#3F1F78"/>
                        <path d="M44 51.2945H43V52.2945H44V51.2945Z" fill="#3F1F78"/>
                        <path d="M45 51.3014H44V52.3014H45V51.3014Z" fill="#3F1F78"/>
                        <path d="M46 51.3082H45V52.3082H46V51.3082Z" fill="#3F1F78"/>
                        <path d="M47 51.3151H46V52.3151H47V51.3151Z" fill="#3F1F78"/>
                        <path d="M48 51.3219H47V52.3219H48V51.3219Z" fill="#3F1F78"/>
                        <path d="M49 51.3288H48V52.3288H49V51.3288Z" fill="#3F1F78"/>
                        <path d="M50 51.3356H49V52.3356H50V51.3356Z" fill="#3F1F78"/>
                        <path d="M51 51.3425H50V52.3425H51V51.3425Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M58 51.3904H57V52.3904H58V51.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 51.3973H58V52.3973H59V51.3973Z" fill="#3F1F78"/>
                        <path d="M60 51.4041H59V52.4041H60V51.4041Z" fill="#3F1F78"/>
                        <path d="M61 51.411H60V52.411H61V51.411Z" fill="#3F1F78"/>
                        <path d="M62 51.4178H61V52.4178H62V51.4178Z" fill="#3F1F78"/>
                        <path d="M63 51.4247H62V52.4247H63V51.4247Z" fill="#3F1F78"/>
                        <path d="M64 51.4315H63V52.4315H64V51.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M70 51.4726H69V52.4726H70V51.4726Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M71 51.4795H70V52.4795H71V51.4795Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M72 51.4863H71V52.4863H72V51.4863Z" fill="#3F1F78"/>
                        <path d="M73 51.4931H72V52.4931H73V51.4931Z" fill="#3F1F78"/>
                        <path d="M74 51.5H73V52.5H74V51.5Z" fill="#3F1F78"/>
                        <path d="M75 51.5069H74V52.5069H75V51.5069Z" fill="#3F1F78"/>
                        <path d="M76 51.5137H75V52.5137H76V51.5137Z" fill="#3F1F78"/>
                        <path d="M77 51.5205H76V52.5205H77V51.5205Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M80 51.5411H79V52.5411H80V51.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 51.5479H80V52.5479H81V51.5479Z" fill="#3F1F78"/>
                        <path d="M82 51.5548H81V52.5548H82V51.5548Z" fill="#3F1F78"/>
                        <path d="M83 51.5616H82V52.5616H83V51.5616Z" fill="#3F1F78"/>
                        <path d="M84 51.5685H83V52.5685H84V51.5685Z" fill="#3F1F78"/>
                        <path d="M85 51.5753H84V52.5753H85V51.5753Z" fill="#3F1F78"/>
                        <path d="M86 51.5822H85V52.5822H86V51.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M92 51.6233H91V52.6233H92V51.6233Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M93 51.6301H92V52.6301H93V51.6301Z" fill="#3F1F78"/>
                        <path d="M94 51.637H93V52.637H94V51.637Z" fill="#3F1F78"/>
                        <path d="M95 51.6438H94V52.6438H95V51.6438Z" fill="#3F1F78"/>
                        <path d="M96 51.6507H95V52.6507H96V51.6507Z" fill="#3F1F78"/>
                        <path d="M97 51.6575H96V52.6575H97V51.6575Z" fill="#3F1F78"/>
                        <path d="M98 51.6644H97V52.6644H98V51.6644Z" fill="#3F1F78"/>
                        <path d="M101 51.6849H100V52.6849H101V51.6849Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M102 51.6918H101V52.6918H102V51.6918Z" fill="#3F1F78"/>
                        <path d="M103 51.6986H102V52.6986H103V51.6986Z" fill="#3F1F78"/>
                        <path d="M104 51.7055H103V52.7055H104V51.7055Z" fill="#3F1F78"/>
                        <path d="M105 51.7123H104V52.7123H105V51.7123Z" fill="#3F1F78"/>
                        <path d="M106 51.7192H105V52.7192H106V51.7192Z" fill="#3F1F78"/>
                        <path d="M107 51.726H106V52.726H107V51.726Z" fill="#3F1F78"/>
                        <path d="M108 51.7329H107V52.7329H108V51.7329Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M118 51.8014H117V52.8014H118V51.8014Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M119 51.8082H118V52.8082H119V51.8082Z" fill="#3F1F78"/>
                        <path d="M120 51.8151H119V52.8151H120V51.8151Z" fill="#3F1F78"/>
                        <path d="M121 51.8219H120V52.8219H121V51.8219Z" fill="#3F1F78"/>
                        <path d="M122 51.8288H121V52.8288H122V51.8288Z" fill="#3F1F78"/>
                        <path d="M123 51.8356H122V52.8356H123V51.8356Z" fill="#3F1F78"/>
                        <path d="M124 51.8425H123V52.8425H124V51.8425Z" fill="#3F1F78"/>
                        <path d="M125 51.8493H124V52.8493H125V51.8493Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M128 51.8699H127V52.8699H128V51.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 51.8767H128V52.8767H129V51.8767Z" fill="#3F1F78"/>
                        <path d="M130 51.8836H129V52.8836H130V51.8836Z" fill="#3F1F78"/>
                        <path d="M131 51.8904H130V52.8904H131V51.8904Z" fill="#3F1F78"/>
                        <path d="M132 51.8973H131V52.8973H132V51.8973Z" fill="#3F1F78"/>
                        <path d="M133 51.9041H132V52.9041H133V51.9041Z" fill="#3F1F78"/>
                        <path d="M134 51.911H133V52.911H134V51.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M140 51.9521H139V52.9521H140V51.9521Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M141 51.9589H140V52.9589H141V51.9589Z" fill="#3F1F78"/>
                        <path d="M142 51.9658H141V52.9658H142V51.9658Z" fill="#3F1F78"/>
                        <path d="M143 51.9726H142V52.9726H143V51.9726Z" fill="#3F1F78"/>
                        <path d="M144 51.9795H143V52.9795H144V51.9795Z" fill="#3F1F78"/>
                        <path d="M145 51.9863H144V52.9863H145V51.9863Z" fill="#3F1F78"/>
                        <path d="M146 51.9931H145V52.9931H146V51.9931Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M7 52.0411H6V53.0411H7V52.0411Z" fill="#3E1E79" fill-opacity="0.560784"/>
                        <path d="M8 52.0479H7V53.0479H8V52.0479Z" fill="#3F1F78"/>
                        <path d="M9 52.0548H8V53.0548H9V52.0548Z" fill="#3F1F78"/>
                        <path d="M10 52.0616H9V53.0616H10V52.0616Z" fill="#3F1F78"/>
                        <path d="M11 52.0685H10V53.0685H11V52.0685Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M18 52.1164H17V53.1164H18V52.1164Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M19 52.1233H18V53.1233H19V52.1233Z" fill="#3F1F78"/>
                        <path d="M20 52.1301H19V53.1301H20V52.1301Z" fill="#3F1F78"/>
                        <path d="M21 52.137H20V53.137H21V52.137Z" fill="#3F1F78"/>
                        <path d="M22 52.1438H21V53.1438H22V52.1438Z" fill="#3F1F78"/>
                        <path d="M23 52.1507H22V53.1507H23V52.1507Z" fill="#3F1F78"/>
                        <path d="M24 52.1575H23V53.1575H24V52.1575Z" fill="#3F1F78"/>
                        <path d="M25 52.1644H24V53.1644H25V52.1644Z" fill="#3F1F78"/>
                        <path d="M26 52.1712H25V53.1712H26V52.1712Z" fill="#3F1F78"/>
                        <path d="M27 52.1781H26V53.1781H27V52.1781Z" fill="#3F1F78"/>
                        <path d="M28 52.1849H27V53.1849H28V52.1849Z" fill="#3F1F78"/>
                        <path d="M29 52.1918H28V53.1918H29V52.1918Z" fill="#3F1F78"/>
                        <path d="M30 52.1986H29V53.1986H30V52.1986Z" fill="#3F1F78"/>
                        <path d="M31 52.2055H30V53.2055H31V52.2055Z" fill="#3F1F78"/>
                        <path d="M32 52.2123H31V53.2123H32V52.2123Z" fill="#3F1F78"/>
                        <path d="M33 52.2192H32V53.2192H33V52.2192Z" fill="#3F1F78"/>
                        <path d="M34 52.226H33V53.226H34V52.226Z" fill="#3F1F78"/>
                        <path d="M35 52.2329H34V53.2329H35V52.2329Z" fill="#3F1F78"/>
                        <path d="M36 52.2397H35V53.2397H36V52.2397Z" fill="#3F1F78"/>
                        <path d="M37 52.2466H36V53.2466H37V52.2466Z" fill="#3F1F78"/>
                        <path d="M38 52.2534H37V53.2534H38V52.2534Z" fill="#3F1F78"/>
                        <path d="M39 52.2603H38V53.2603H39V52.2603Z" fill="#3F1F78"/>
                        <path d="M40 52.2671H39V53.2671H40V52.2671Z" fill="#3F1F78"/>
                        <path d="M41 52.274H40V53.274H41V52.274Z" fill="#3F1F78"/>
                        <path d="M42 52.2808H41V53.2808H42V52.2808Z" fill="#3F1F78"/>
                        <path d="M43 52.2877H42V53.2877H43V52.2877Z" fill="#3F1F78"/>
                        <path d="M44 52.2945H43V53.2945H44V52.2945Z" fill="#3F1F78"/>
                        <path d="M45 52.3014H44V53.3014H45V52.3014Z" fill="#3F1F78"/>
                        <path d="M46 52.3082H45V53.3082H46V52.3082Z" fill="#3F1F78"/>
                        <path d="M47 52.3151H46V53.3151H47V52.3151Z" fill="#3F1F78"/>
                        <path d="M48 52.3219H47V53.3219H48V52.3219Z" fill="#3F1F78"/>
                        <path d="M49 52.3288H48V53.3288H49V52.3288Z" fill="#3F1F78"/>
                        <path d="M50 52.3356H49V53.3356H50V52.3356Z" fill="#3F1F78"/>
                        <path d="M51 52.3425H50V53.3425H51V52.3425Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M58 52.3904H57V53.3904H58V52.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 52.3973H58V53.3973H59V52.3973Z" fill="#3F1F78"/>
                        <path d="M60 52.4041H59V53.4041H60V52.4041Z" fill="#3F1F78"/>
                        <path d="M61 52.411H60V53.411H61V52.411Z" fill="#3F1F78"/>
                        <path d="M62 52.4178H61V53.4178H62V52.4178Z" fill="#3F1F78"/>
                        <path d="M63 52.4247H62V53.4247H63V52.4247Z" fill="#3F1F78"/>
                        <path d="M64 52.4315H63V53.4315H64V52.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M71 52.4795H70V53.4795H71V52.4795Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M72 52.4863H71V53.4863H72V52.4863Z" fill="#3F1F78"/>
                        <path d="M73 52.4931H72V53.4931H73V52.4931Z" fill="#3F1F78"/>
                        <path d="M74 52.5H73V53.5H74V52.5Z" fill="#3F1F78"/>
                        <path d="M75 52.5069H74V53.5069H75V52.5069Z" fill="#3F1F78"/>
                        <path d="M76 52.5137H75V53.5137H76V52.5137Z" fill="#3F1F78"/>
                        <path d="M77 52.5205H76V53.5205H77V52.5205Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M80 52.5411H79V53.5411H80V52.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 52.5479H80V53.5479H81V52.5479Z" fill="#3F1F78"/>
                        <path d="M82 52.5548H81V53.5548H82V52.5548Z" fill="#3F1F78"/>
                        <path d="M83 52.5616H82V53.5616H83V52.5616Z" fill="#3F1F78"/>
                        <path d="M84 52.5685H83V53.5685H84V52.5685Z" fill="#3F1F78"/>
                        <path d="M85 52.5753H84V53.5753H85V52.5753Z" fill="#3F1F78"/>
                        <path d="M86 52.5822H85V53.5822H86V52.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M92 52.6233H91V53.6233H92V52.6233Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M93 52.6301H92V53.6301H93V52.6301Z" fill="#3F1F78"/>
                        <path d="M94 52.637H93V53.637H94V52.637Z" fill="#3F1F78"/>
                        <path d="M95 52.6438H94V53.6438H95V52.6438Z" fill="#3F1F78"/>
                        <path d="M96 52.6507H95V53.6507H96V52.6507Z" fill="#3F1F78"/>
                        <path d="M97 52.6575H96V53.6575H97V52.6575Z" fill="#3F1F78"/>
                        <path d="M98 52.6644H97V53.6644H98V52.6644Z" fill="#3F1F78"/>
                        <path d="M101 52.6849H100V53.6849H101V52.6849Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M102 52.6918H101V53.6918H102V52.6918Z" fill="#3F1F78"/>
                        <path d="M103 52.6986H102V53.6986H103V52.6986Z" fill="#3F1F78"/>
                        <path d="M104 52.7055H103V53.7055H104V52.7055Z" fill="#3F1F78"/>
                        <path d="M105 52.7123H104V53.7123H105V52.7123Z" fill="#3F1F78"/>
                        <path d="M106 52.7192H105V53.7192H106V52.7192Z" fill="#3F1F78"/>
                        <path d="M107 52.726H106V53.726H107V52.726Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M119 52.8082H118V53.8082H119V52.8082Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M120 52.8151H119V53.8151H120V52.8151Z" fill="#3F1F78"/>
                        <path d="M121 52.8219H120V53.8219H121V52.8219Z" fill="#3F1F78"/>
                        <path d="M122 52.8288H121V53.8288H122V52.8288Z" fill="#3F1F78"/>
                        <path d="M123 52.8356H122V53.8356H123V52.8356Z" fill="#3F1F78"/>
                        <path d="M124 52.8425H123V53.8425H124V52.8425Z" fill="#3F1F78"/>
                        <path d="M125 52.8493H124V53.8493H125V52.8493Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M128 52.8699H127V53.8699H128V52.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 52.8767H128V53.8767H129V52.8767Z" fill="#3F1F78"/>
                        <path d="M130 52.8836H129V53.8836H130V52.8836Z" fill="#3F1F78"/>
                        <path d="M131 52.8904H130V53.8904H131V52.8904Z" fill="#3F1F78"/>
                        <path d="M132 52.8973H131V53.8973H132V52.8973Z" fill="#3F1F78"/>
                        <path d="M133 52.9041H132V53.9041H133V52.9041Z" fill="#3F1F78"/>
                        <path d="M134 52.911H133V53.911H134V52.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M140 52.9521H139V53.9521H140V52.9521Z" fill="#402079" fill-opacity="0.686275"/>
                        <path d="M141 52.9589H140V53.9589H141V52.9589Z" fill="#3F1F78"/>
                        <path d="M142 52.9658H141V53.9658H142V52.9658Z" fill="#3F1F78"/>
                        <path d="M143 52.9726H142V53.9726H143V52.9726Z" fill="#3F1F78"/>
                        <path d="M144 52.9795H143V53.9795H144V52.9795Z" fill="#3F1F78"/>
                        <path d="M145 52.9863H144V53.9863H145V52.9863Z" fill="#3F1F78"/>
                        <path d="M146 52.9931H145V53.9931H146V52.9931Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M8 53.0479H7V54.0479H8V53.0479Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M9 53.0548H8V54.0548H9V53.0548Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M10 53.0616H9V54.0616H10V53.0616Z" fill="#3F1F78"/>
                        <path d="M11 53.0685H10V54.0685H11V53.0685Z" fill="#3F1F78"/>
                        <path d="M12 53.0753H11V54.0753H12V53.0753Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M19 53.1233H18V54.1233H19V53.1233Z" fill="#402079" fill-opacity="0.439216"/>
                        <path d="M20 53.1301H19V54.1301H20V53.1301Z" fill="#3F1F78"/>
                        <path d="M21 53.137H20V54.137H21V53.137Z" fill="#3F1F78"/>
                        <path d="M22 53.1438H21V54.1438H22V53.1438Z" fill="#3F1F78"/>
                        <path d="M23 53.1507H22V54.1507H23V53.1507Z" fill="#3F1F78"/>
                        <path d="M24 53.1575H23V54.1575H24V53.1575Z" fill="#3F1F78"/>
                        <path d="M25 53.1644H24V54.1644H25V53.1644Z" fill="#3F1F78"/>
                        <path d="M26 53.1712H25V54.1712H26V53.1712Z" fill="#3F1F78"/>
                        <path d="M27 53.1781H26V54.1781H27V53.1781Z" fill="#3F1F78"/>
                        <path d="M28 53.1849H27V54.1849H28V53.1849Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M29 53.1918H28V54.1918H29V53.1918Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M30 53.1986H29V54.1986H30V53.1986Z" fill="#3F1F78"/>
                        <path d="M31 53.2055H30V54.2055H31V53.2055Z" fill="#3F1F78"/>
                        <path d="M32 53.2123H31V54.2123H32V53.2123Z" fill="#3F1F78"/>
                        <path d="M33 53.2192H32V54.2192H33V53.2192Z" fill="#3F1F78"/>
                        <path d="M34 53.226H33V54.226H34V53.226Z" fill="#3F1F78"/>
                        <path d="M35 53.2329H34V54.2329H35V53.2329Z" fill="#3F1F78"/>
                        <path d="M36 53.2397H35V54.2397H36V53.2397Z" fill="#3F1F78"/>
                        <path d="M37 53.2466H36V54.2466H37V53.2466Z" fill="#3F1F78"/>
                        <path d="M38 53.2534H37V54.2534H38V53.2534Z" fill="#3F1F78"/>
                        <path d="M39 53.2603H38V54.2603H39V53.2603Z" fill="#3F1F78"/>
                        <path d="M40 53.2671H39V54.2671H40V53.2671Z" fill="#3F1F78"/>
                        <path d="M41 53.274H40V54.274H41V53.274Z" fill="#3E1E77" fill-opacity="0.560784"/>
                        <path d="M42 53.2808H41V54.2808H42V53.2808Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M43 53.2877H42V54.2877H43V53.2877Z" fill="#3F1F78"/>
                        <path d="M44 53.2945H43V54.2945H44V53.2945Z" fill="#3F1F78"/>
                        <path d="M45 53.3014H44V54.3014H45V53.3014Z" fill="#3F1F78"/>
                        <path d="M46 53.3082H45V54.3082H46V53.3082Z" fill="#3F1F78"/>
                        <path d="M47 53.3151H46V54.3151H47V53.3151Z" fill="#3F1F78"/>
                        <path d="M48 53.3219H47V54.3219H48V53.3219Z" fill="#3F1F78"/>
                        <path d="M49 53.3288H48V54.3288H49V53.3288Z" fill="#3F1F78"/>
                        <path d="M50 53.3356H49V54.3356H50V53.3356Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M58 53.3904H57V54.3904H58V53.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 53.3973H58V54.3973H59V53.3973Z" fill="#3F1F78"/>
                        <path d="M60 53.4041H59V54.4041H60V53.4041Z" fill="#3F1F78"/>
                        <path d="M61 53.411H60V54.411H61V53.411Z" fill="#3F1F78"/>
                        <path d="M62 53.4178H61V54.4178H62V53.4178Z" fill="#3F1F78"/>
                        <path d="M63 53.4247H62V54.4247H63V53.4247Z" fill="#3F1F78"/>
                        <path d="M64 53.4315H63V54.4315H64V53.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M71 53.4795H70V54.4795H71V53.4795Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M72 53.4863H71V54.4863H72V53.4863Z" fill="#3F1F78"/>
                        <path d="M73 53.4931H72V54.4931H73V53.4931Z" fill="#3F1F78"/>
                        <path d="M74 53.5H73V54.5H74V53.5Z" fill="#3F1F78"/>
                        <path d="M75 53.5069H74V54.5069H75V53.5069Z" fill="#3F1F78"/>
                        <path d="M76 53.5137H75V54.5137H76V53.5137Z" fill="#3F1F78"/>
                        <path d="M77 53.5205H76V54.5205H77V53.5205Z" fill="#3F1F78"/>
                        <path d="M78 53.5274H77V54.5274H78V53.5274Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M80 53.5411H79V54.5411H80V53.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 53.5479H80V54.5479H81V53.5479Z" fill="#3F1F78"/>
                        <path d="M82 53.5548H81V54.5548H82V53.5548Z" fill="#3F1F78"/>
                        <path d="M83 53.5616H82V54.5616H83V53.5616Z" fill="#3F1F78"/>
                        <path d="M84 53.5685H83V54.5685H84V53.5685Z" fill="#3F1F78"/>
                        <path d="M85 53.5753H84V54.5753H85V53.5753Z" fill="#3F1F78"/>
                        <path d="M86 53.5822H85V54.5822H86V53.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M92 53.6233H91V54.6233H92V53.6233Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M93 53.6301H92V54.6301H93V53.6301Z" fill="#3F1F78"/>
                        <path d="M94 53.637H93V54.637H94V53.637Z" fill="#3F1F78"/>
                        <path d="M95 53.6438H94V54.6438H95V53.6438Z" fill="#3F1F78"/>
                        <path d="M96 53.6507H95V54.6507H96V53.6507Z" fill="#3F1F78"/>
                        <path d="M97 53.6575H96V54.6575H97V53.6575Z" fill="#3F1F78"/>
                        <path d="M98 53.6644H97V54.6644H98V53.6644Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M101 53.6849H100V54.6849H101V53.6849Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M102 53.6918H101V54.6918H102V53.6918Z" fill="#3F1F78"/>
                        <path d="M103 53.6986H102V54.6986H103V53.6986Z" fill="#3F1F78"/>
                        <path d="M104 53.7055H103V54.7055H104V53.7055Z" fill="#3F1F78"/>
                        <path d="M105 53.7123H104V54.7123H105V53.7123Z" fill="#3F1F78"/>
                        <path d="M106 53.7192H105V54.7192H106V53.7192Z" fill="#3F1F78"/>
                        <path d="M107 53.726H106V54.726H107V53.726Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M119 53.8082H118V54.8082H119V53.8082Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M120 53.8151H119V54.8151H120V53.8151Z" fill="#3F1F78"/>
                        <path d="M121 53.8219H120V54.8219H121V53.8219Z" fill="#3F1F78"/>
                        <path d="M122 53.8288H121V54.8288H122V53.8288Z" fill="#3F1F78"/>
                        <path d="M123 53.8356H122V54.8356H123V53.8356Z" fill="#3F1F78"/>
                        <path d="M124 53.8425H123V54.8425H124V53.8425Z" fill="#3F1F78"/>
                        <path d="M125 53.8493H124V54.8493H125V53.8493Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M128 53.8699H127V54.8699H128V53.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 53.8767H128V54.8767H129V53.8767Z" fill="#3F1F78"/>
                        <path d="M130 53.8836H129V54.8836H130V53.8836Z" fill="#3F1F78"/>
                        <path d="M131 53.8904H130V54.8904H131V53.8904Z" fill="#3F1F78"/>
                        <path d="M132 53.8973H131V54.8973H132V53.8973Z" fill="#3F1F78"/>
                        <path d="M133 53.9041H132V54.9041H133V53.9041Z" fill="#3F1F78"/>
                        <path d="M134 53.911H133V54.911H134V53.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M139 53.9452H138V54.9452H139V53.9452Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M140 53.9521H139V54.9521H140V53.9521Z" fill="#3F1F78"/>
                        <path d="M141 53.9589H140V54.9589H141V53.9589Z" fill="#3F1F78"/>
                        <path d="M142 53.9658H141V54.9658H142V53.9658Z" fill="#3F1F78"/>
                        <path d="M143 53.9726H142V54.9726H143V53.9726Z" fill="#3F1F78"/>
                        <path d="M144 53.9795H143V54.9795H144V53.9795Z" fill="#3F1F78"/>
                        <path d="M145 53.9863H144V54.9863H145V53.9863Z" fill="#3F1F78"/>
                        <path d="M146 53.9931H145V54.9931H146V53.9931Z" fill="#412077" fill-opacity="0.309804"/>
                        <path d="M10 54.0616H9V55.0616H10V54.0616Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M11 54.0685H10V55.0685H11V54.0685Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M12 54.0753H11V55.0753H12V54.0753Z" fill="#3F1F78"/>
                        <path d="M13 54.0822H12V55.0822H13V54.0822Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M20 54.1301H19V55.1301H20V54.1301Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M21 54.137H20V55.137H21V54.137Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M22 54.1438H21V55.1438H22V54.1438Z" fill="#3F1F78"/>
                        <path d="M23 54.1507H22V55.1507H23V54.1507Z" fill="#3F1F78"/>
                        <path d="M24 54.1575H23V55.1575H24V54.1575Z" fill="#3F1F78"/>
                        <path d="M25 54.1644H24V55.1644H25V54.1644Z" fill="#3F1F78"/>
                        <path d="M26 54.1712H25V55.1712H26V54.1712Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M27 54.1781H26V55.1781H27V54.1781Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M29 54.1918H28V55.1918H29V54.1918Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M30 54.1986H29V55.1986H30V54.1986Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M31 54.2055H30V55.2055H31V54.2055Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M32 54.2123H31V55.2123H32V54.2123Z" fill="#3F1F78"/>
                        <path d="M33 54.2192H32V55.2192H33V54.2192Z" fill="#3F1F78"/>
                        <path d="M34 54.226H33V55.226H34V54.226Z" fill="#3F1F78"/>
                        <path d="M35 54.2329H34V55.2329H35V54.2329Z" fill="#3F1F78"/>
                        <path d="M36 54.2397H35V55.2397H36V54.2397Z" fill="#3F1F78"/>
                        <path d="M37 54.2466H36V55.2466H37V54.2466Z" fill="#3F1F78"/>
                        <path d="M38 54.2534H37V55.2534H38V54.2534Z" fill="#3F1F78"/>
                        <path d="M39 54.2603H38V55.2603H39V54.2603Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M40 54.2671H39V55.2671H40V54.2671Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M42 54.2808H41V55.2808H42V54.2808Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M43 54.2877H42V55.2877H43V54.2877Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M44 54.2945H43V55.2945H44V54.2945Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M45 54.3014H44V55.3014H45V54.3014Z" fill="#3F1F78"/>
                        <path d="M46 54.3082H45V55.3082H46V54.3082Z" fill="#3F1F78"/>
                        <path d="M47 54.3151H46V55.3151H47V54.3151Z" fill="#3F1F78"/>
                        <path d="M48 54.3219H47V55.3219H48V54.3219Z" fill="#3F1F78"/>
                        <path d="M49 54.3288H48V55.3288H49V54.3288Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M50 54.3356H49V55.3356H50V54.3356Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M58 54.3904H57V55.3904H58V54.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 54.3973H58V55.3973H59V54.3973Z" fill="#3F1F78"/>
                        <path d="M60 54.4041H59V55.4041H60V54.4041Z" fill="#3F1F78"/>
                        <path d="M61 54.411H60V55.411H61V54.411Z" fill="#3F1F78"/>
                        <path d="M62 54.4178H61V55.4178H62V54.4178Z" fill="#3F1F78"/>
                        <path d="M63 54.4247H62V55.4247H63V54.4247Z" fill="#3F1F78"/>
                        <path d="M64 54.4315H63V55.4315H64V54.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M72 54.4863H71V55.4863H72V54.4863Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M73 54.4931H72V55.4931H73V54.4931Z" fill="#3F1F78"/>
                        <path d="M74 54.5H73V55.5H74V54.5Z" fill="#3F1F78"/>
                        <path d="M75 54.5069H74V55.5069H75V54.5069Z" fill="#3F1F78"/>
                        <path d="M76 54.5137H75V55.5137H76V54.5137Z" fill="#3F1F78"/>
                        <path d="M77 54.5205H76V55.5205H77V54.5205Z" fill="#3F1F78"/>
                        <path d="M78 54.5274H77V55.5274H78V54.5274Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M80 54.5411H79V55.5411H80V54.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 54.5479H80V55.5479H81V54.5479Z" fill="#3F1F78"/>
                        <path d="M82 54.5548H81V55.5548H82V54.5548Z" fill="#3F1F78"/>
                        <path d="M83 54.5616H82V55.5616H83V54.5616Z" fill="#3F1F78"/>
                        <path d="M84 54.5685H83V55.5685H84V54.5685Z" fill="#3F1F78"/>
                        <path d="M85 54.5753H84V55.5753H85V54.5753Z" fill="#3F1F78"/>
                        <path d="M86 54.5822H85V55.5822H86V54.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M87 54.589H86V55.589H87V54.589Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M88 54.5959H87V55.5959H88V54.5959Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M89 54.6027H88V55.6027H89V54.6027Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M90 54.6096H89V55.6096H90V54.6096Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M91 54.6164H90V55.6164H91V54.6164Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M92 54.6233H91V55.6233H92V54.6233Z" fill="#3F1F78"/>
                        <path d="M93 54.6301H92V55.6301H93V54.6301Z" fill="#3F1F78"/>
                        <path d="M94 54.637H93V55.637H94V54.637Z" fill="#3F1F78"/>
                        <path d="M95 54.6438H94V55.6438H95V54.6438Z" fill="#3F1F78"/>
                        <path d="M96 54.6507H95V55.6507H96V54.6507Z" fill="#3F1F78"/>
                        <path d="M97 54.6575H96V55.6575H97V54.6575Z" fill="#3F1F78"/>
                        <path d="M98 54.6644H97V55.6644H98V54.6644Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M101 54.6849H100V55.6849H101V54.6849Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M102 54.6918H101V55.6918H102V54.6918Z" fill="#3F1F78"/>
                        <path d="M103 54.6986H102V55.6986H103V54.6986Z" fill="#3F1F78"/>
                        <path d="M104 54.7055H103V55.7055H104V54.7055Z" fill="#3F1F78"/>
                        <path d="M105 54.7123H104V55.7123H105V54.7123Z" fill="#3F1F78"/>
                        <path d="M106 54.7192H105V55.7192H106V54.7192Z" fill="#3F1F78"/>
                        <path d="M107 54.726H106V55.726H107V54.726Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M119 54.8082H118V55.8082H119V54.8082Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M120 54.8151H119V55.8151H120V54.8151Z" fill="#3F1F78"/>
                        <path d="M121 54.8219H120V55.8219H121V54.8219Z" fill="#3F1F78"/>
                        <path d="M122 54.8288H121V55.8288H122V54.8288Z" fill="#3F1F78"/>
                        <path d="M123 54.8356H122V55.8356H123V54.8356Z" fill="#3F1F78"/>
                        <path d="M124 54.8425H123V55.8425H124V54.8425Z" fill="#3F1F78"/>
                        <path d="M125 54.8493H124V55.8493H125V54.8493Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M128 54.8699H127V55.8699H128V54.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 54.8767H128V55.8767H129V54.8767Z" fill="#3F1F78"/>
                        <path d="M130 54.8836H129V55.8836H130V54.8836Z" fill="#3F1F78"/>
                        <path d="M131 54.8904H130V55.8904H131V54.8904Z" fill="#3F1F78"/>
                        <path d="M132 54.8973H131V55.8973H132V54.8973Z" fill="#3F1F78"/>
                        <path d="M133 54.9041H132V55.9041H133V54.9041Z" fill="#3F1F78"/>
                        <path d="M134 54.911H133V55.911H134V54.911Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M135 54.9178H134V55.9178H135V54.9178Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M136 54.9247H135V55.9247H136V54.9247Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M137 54.9315H136V55.9315H137V54.9315Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M138 54.9384H137V55.9384H138V54.9384Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M139 54.9452H138V55.9452H139V54.9452Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M140 54.9521H139V55.9521H140V54.9521Z" fill="#3F1F78"/>
                        <path d="M141 54.9589H140V55.9589H141V54.9589Z" fill="#3F1F78"/>
                        <path d="M142 54.9658H141V55.9658H142V54.9658Z" fill="#3F1F78"/>
                        <path d="M143 54.9726H142V55.9726H143V54.9726Z" fill="#3F1F78"/>
                        <path d="M144 54.9795H143V55.9795H144V54.9795Z" fill="#3F1F78"/>
                        <path d="M145 54.9863H144V55.9863H145V54.9863Z" fill="#3F1F78"/>
                        <path d="M146 54.9931H145V55.9931H146V54.9931Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M12 55.0753H11V56.0753H12V55.0753Z" fill="#41207B" fill-opacity="0.309804"/>
                        <path d="M13 55.0822H12V56.0822H13V55.0822Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M14 55.089H13V56.089H14V55.089Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M22 55.1438H21V56.1438H22V55.1438Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M23 55.1507H22V56.1507H23V55.1507Z" fill="#41207B" fill-opacity="0.309804"/>
                        <path d="M24 55.1575H23V56.1575H24V55.1575Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M25 55.1644H24V56.1644H25V55.1644Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M32 55.2123H31V56.2123H32V55.2123Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M33 55.2192H32V56.2192H33V55.2192Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M34 55.226H33V56.226H34V55.226Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M35 55.2329H34V56.2329H35V55.2329Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M36 55.2397H35V56.2397H36V55.2397Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M37 55.2466H36V56.2466H37V55.2466Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M38 55.2534H37V56.2534H38V55.2534Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M45 55.3014H44V56.3014H45V55.3014Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M46 55.3082H45V56.3082H46V55.3082Z" fill="#41207B" fill-opacity="0.309804"/>
                        <path d="M47 55.3151H46V56.3151H47V55.3151Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M48 55.3219H47V56.3219H48V55.3219Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M58 55.3904H57V56.3904H58V55.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 55.3973H58V56.3973H59V55.3973Z" fill="#3F1F78"/>
                        <path d="M60 55.4041H59V56.4041H60V55.4041Z" fill="#3F1F78"/>
                        <path d="M61 55.411H60V56.411H61V55.411Z" fill="#3F1F78"/>
                        <path d="M62 55.4178H61V56.4178H62V55.4178Z" fill="#3F1F78"/>
                        <path d="M63 55.4247H62V56.4247H63V55.4247Z" fill="#3F1F78"/>
                        <path d="M64 55.4315H63V56.4315H64V55.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M72 55.4863H71V56.4863H72V55.4863Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M73 55.4931H72V56.4931H73V55.4931Z" fill="#3F1F78"/>
                        <path d="M74 55.5H73V56.5H74V55.5Z" fill="#3F1F78"/>
                        <path d="M75 55.5069H74V56.5069H75V55.5069Z" fill="#3F1F78"/>
                        <path d="M76 55.5137H75V56.5137H76V55.5137Z" fill="#3F1F78"/>
                        <path d="M77 55.5205H76V56.5205H77V55.5205Z" fill="#3F1F78"/>
                        <path d="M78 55.5274H77V56.5274H78V55.5274Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M80 55.5411H79V56.5411H80V55.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 55.5479H80V56.5479H81V55.5479Z" fill="#3F1F78"/>
                        <path d="M82 55.5548H81V56.5548H82V55.5548Z" fill="#3F1F78"/>
                        <path d="M83 55.5616H82V56.5616H83V55.5616Z" fill="#3F1F78"/>
                        <path d="M84 55.5685H83V56.5685H84V55.5685Z" fill="#3F1F78"/>
                        <path d="M85 55.5753H84V56.5753H85V55.5753Z" fill="#3F1F78"/>
                        <path d="M86 55.5822H85V56.5822H86V55.5822Z" fill="#3F1F78"/>
                        <path d="M87 55.589H86V56.589H87V55.589Z" fill="#3F1F78"/>
                        <path d="M88 55.5959H87V56.5959H88V55.5959Z" fill="#3F1F78"/>
                        <path d="M89 55.6027H88V56.6027H89V55.6027Z" fill="#3F1F78"/>
                        <path d="M90 55.6096H89V56.6096H90V55.6096Z" fill="#3F1F78"/>
                        <path d="M91 55.6164H90V56.6164H91V55.6164Z" fill="#3F1F78"/>
                        <path d="M92 55.6233H91V56.6233H92V55.6233Z" fill="#3F1F78"/>
                        <path d="M93 55.6301H92V56.6301H93V55.6301Z" fill="#3F1F78"/>
                        <path d="M94 55.637H93V56.637H94V55.637Z" fill="#3F1F78"/>
                        <path d="M95 55.6438H94V56.6438H95V55.6438Z" fill="#3F1F78"/>
                        <path d="M96 55.6507H95V56.6507H96V55.6507Z" fill="#3F1F78"/>
                        <path d="M97 55.6575H96V56.6575H97V55.6575Z" fill="#3F1F78"/>
                        <path d="M98 55.6644H97V56.6644H98V55.6644Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M101 55.6849H100V56.6849H101V55.6849Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M102 55.6918H101V56.6918H102V55.6918Z" fill="#3F1F78"/>
                        <path d="M103 55.6986H102V56.6986H103V55.6986Z" fill="#3F1F78"/>
                        <path d="M104 55.7055H103V56.7055H104V55.7055Z" fill="#3F1F78"/>
                        <path d="M105 55.7123H104V56.7123H105V55.7123Z" fill="#3F1F78"/>
                        <path d="M106 55.7192H105V56.7192H106V55.7192Z" fill="#3F1F78"/>
                        <path d="M107 55.726H106V56.726H107V55.726Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M119 55.8082H118V56.8082H119V55.8082Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M120 55.8151H119V56.8151H120V55.8151Z" fill="#3F1F78"/>
                        <path d="M121 55.8219H120V56.8219H121V55.8219Z" fill="#3F1F78"/>
                        <path d="M122 55.8288H121V56.8288H122V55.8288Z" fill="#3F1F78"/>
                        <path d="M123 55.8356H122V56.8356H123V55.8356Z" fill="#3F1F78"/>
                        <path d="M124 55.8425H123V56.8425H124V55.8425Z" fill="#3F1F78"/>
                        <path d="M125 55.8493H124V56.8493H125V55.8493Z" fill="#3F1F77" fill-opacity="0.686275"/>
                        <path d="M128 55.8699H127V56.8699H128V55.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 55.8767H128V56.8767H129V55.8767Z" fill="#3F1F78"/>
                        <path d="M130 55.8836H129V56.8836H130V55.8836Z" fill="#3F1F78"/>
                        <path d="M131 55.8904H130V56.8904H131V55.8904Z" fill="#3F1F78"/>
                        <path d="M132 55.8973H131V56.8973H132V55.8973Z" fill="#3F1F78"/>
                        <path d="M133 55.9041H132V56.9041H133V55.9041Z" fill="#3F1F78"/>
                        <path d="M134 55.911H133V56.911H134V55.911Z" fill="#3F1F78"/>
                        <path d="M135 55.9178H134V56.9178H135V55.9178Z" fill="#3F1F78"/>
                        <path d="M136 55.9247H135V56.9247H136V55.9247Z" fill="#3F1F78"/>
                        <path d="M137 55.9315H136V56.9315H137V55.9315Z" fill="#3F1F78"/>
                        <path d="M138 55.9384H137V56.9384H138V55.9384Z" fill="#3F1F78"/>
                        <path d="M139 55.9452H138V56.9452H139V55.9452Z" fill="#3F1F78"/>
                        <path d="M140 55.9521H139V56.9521H140V55.9521Z" fill="#3F1F78"/>
                        <path d="M141 55.9589H140V56.9589H141V55.9589Z" fill="#3F1F78"/>
                        <path d="M142 55.9658H141V56.9658H142V55.9658Z" fill="#3F1F78"/>
                        <path d="M143 55.9726H142V56.9726H143V55.9726Z" fill="#3F1F78"/>
                        <path d="M144 55.9795H143V56.9795H144V55.9795Z" fill="#3F1F78"/>
                        <path d="M145 55.9863H144V56.9863H145V55.9863Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M27 56.1781H26V57.1781H27V56.1781Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M28 56.1849H27V57.1849H28V56.1849Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M29 56.1918H28V57.1918H29V56.1918Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M40 56.2671H39V57.2671H40V56.2671Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M41 56.274H40V57.274H41V56.274Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M42 56.2808H41V57.2808H42V56.2808Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M58 56.3904H57V57.3904H58V56.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 56.3973H58V57.3973H59V56.3973Z" fill="#3F1F78"/>
                        <path d="M60 56.4041H59V57.4041H60V56.4041Z" fill="#3F1F78"/>
                        <path d="M61 56.411H60V57.411H61V56.411Z" fill="#3F1F78"/>
                        <path d="M62 56.4178H61V57.4178H62V56.4178Z" fill="#3F1F78"/>
                        <path d="M63 56.4247H62V57.4247H63V56.4247Z" fill="#3F1F78"/>
                        <path d="M64 56.4315H63V57.4315H64V56.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M71 56.4795H70V57.4795H71V56.4795Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M72 56.4863H71V57.4863H72V56.4863Z" fill="#3F1F78"/>
                        <path d="M73 56.4931H72V57.4931H73V56.4931Z" fill="#3F1F78"/>
                        <path d="M74 56.5H73V57.5H74V56.5Z" fill="#3F1F78"/>
                        <path d="M75 56.5069H74V57.5069H75V56.5069Z" fill="#3F1F78"/>
                        <path d="M76 56.5137H75V57.5137H76V56.5137Z" fill="#3F1F78"/>
                        <path d="M77 56.5205H76V57.5205H77V56.5205Z" fill="#3F1F78"/>
                        <path d="M78 56.5274H77V57.5274H78V56.5274Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M80 56.5411H79V57.5411H80V56.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 56.5479H80V57.5479H81V56.5479Z" fill="#3F1F78"/>
                        <path d="M82 56.5548H81V57.5548H82V56.5548Z" fill="#3F1F78"/>
                        <path d="M83 56.5616H82V57.5616H83V56.5616Z" fill="#3F1F78"/>
                        <path d="M84 56.5685H83V57.5685H84V56.5685Z" fill="#3F1F78"/>
                        <path d="M85 56.5753H84V57.5753H85V56.5753Z" fill="#3F1F78"/>
                        <path d="M86 56.5822H85V57.5822H86V56.5822Z" fill="#3F1F78"/>
                        <path d="M87 56.589H86V57.589H87V56.589Z" fill="#3F1F78"/>
                        <path d="M88 56.5959H87V57.5959H88V56.5959Z" fill="#3F1F78"/>
                        <path d="M89 56.6027H88V57.6027H89V56.6027Z" fill="#3F1F78"/>
                        <path d="M90 56.6096H89V57.6096H90V56.6096Z" fill="#3F1F78"/>
                        <path d="M91 56.6164H90V57.6164H91V56.6164Z" fill="#3F1F78"/>
                        <path d="M92 56.6233H91V57.6233H92V56.6233Z" fill="#3F1F78"/>
                        <path d="M93 56.6301H92V57.6301H93V56.6301Z" fill="#3F1F78"/>
                        <path d="M94 56.637H93V57.637H94V56.637Z" fill="#3F1F78"/>
                        <path d="M95 56.6438H94V57.6438H95V56.6438Z" fill="#3F1F78"/>
                        <path d="M96 56.6507H95V57.6507H96V56.6507Z" fill="#3F1F78"/>
                        <path d="M97 56.6575H96V57.6575H97V56.6575Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M101 56.6849H100V57.6849H101V56.6849Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M102 56.6918H101V57.6918H102V56.6918Z" fill="#3F1F78"/>
                        <path d="M103 56.6986H102V57.6986H103V56.6986Z" fill="#3F1F78"/>
                        <path d="M104 56.7055H103V57.7055H104V56.7055Z" fill="#3F1F78"/>
                        <path d="M105 56.7123H104V57.7123H105V56.7123Z" fill="#3F1F78"/>
                        <path d="M106 56.7192H105V57.7192H106V56.7192Z" fill="#3F1F78"/>
                        <path d="M107 56.726H106V57.726H107V56.726Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M119 56.8082H118V57.8082H119V56.8082Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M120 56.8151H119V57.8151H120V56.8151Z" fill="#3F1F78"/>
                        <path d="M121 56.8219H120V57.8219H121V56.8219Z" fill="#3F1F78"/>
                        <path d="M122 56.8288H121V57.8288H122V56.8288Z" fill="#3F1F78"/>
                        <path d="M123 56.8356H122V57.8356H123V56.8356Z" fill="#3F1F78"/>
                        <path d="M124 56.8425H123V57.8425H124V56.8425Z" fill="#3F1F78"/>
                        <path d="M125 56.8493H124V57.8493H125V56.8493Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M128 56.8699H127V57.8699H128V56.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 56.8767H128V57.8767H129V56.8767Z" fill="#3F1F78"/>
                        <path d="M130 56.8836H129V57.8836H130V56.8836Z" fill="#3F1F78"/>
                        <path d="M131 56.8904H130V57.8904H131V56.8904Z" fill="#3F1F78"/>
                        <path d="M132 56.8973H131V57.8973H132V56.8973Z" fill="#3F1F78"/>
                        <path d="M133 56.9041H132V57.9041H133V56.9041Z" fill="#3F1F78"/>
                        <path d="M134 56.911H133V57.911H134V56.911Z" fill="#3F1F78"/>
                        <path d="M135 56.9178H134V57.9178H135V56.9178Z" fill="#3F1F78"/>
                        <path d="M136 56.9247H135V57.9247H136V56.9247Z" fill="#3F1F78"/>
                        <path d="M137 56.9315H136V57.9315H137V56.9315Z" fill="#3F1F78"/>
                        <path d="M138 56.9384H137V57.9384H138V56.9384Z" fill="#3F1F78"/>
                        <path d="M139 56.9452H138V57.9452H139V56.9452Z" fill="#3F1F78"/>
                        <path d="M140 56.9521H139V57.9521H140V56.9521Z" fill="#3F1F78"/>
                        <path d="M141 56.9589H140V57.9589H141V56.9589Z" fill="#3F1F78"/>
                        <path d="M142 56.9658H141V57.9658H142V56.9658Z" fill="#3F1F78"/>
                        <path d="M143 56.9726H142V57.9726H143V56.9726Z" fill="#3F1F78"/>
                        <path d="M144 56.9795H143V57.9795H144V56.9795Z" fill="#3F1F78"/>
                        <path d="M145 56.9863H144V57.9863H145V56.9863Z" fill="#412177" fill-opacity="0.184314"/>
                        <path d="M23 57.1507H22V58.1507H23V57.1507Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M24 57.1575H23V58.1575H24V57.1575Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M25 57.1644H24V58.1644H25V57.1644Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M26 57.1712H25V58.1712H26V57.1712Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M27 57.1781H26V58.1781H27V57.1781Z" fill="#3F1F78"/>
                        <path d="M28 57.1849H27V58.1849H28V57.1849Z" fill="#3F1F78"/>
                        <path d="M29 57.1918H28V58.1918H29V57.1918Z" fill="#3F1F78"/>
                        <path d="M30 57.1986H29V58.1986H30V57.1986Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M31 57.2055H30V58.2055H31V57.2055Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M32 57.2123H31V58.2123H32V57.2123Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M33 57.2192H32V58.2192H33V57.2192Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M36 57.2397H35V58.2397H36V57.2397Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M37 57.2466H36V58.2466H37V57.2466Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M38 57.2534H37V58.2534H38V57.2534Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M39 57.2603H38V58.2603H39V57.2603Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M40 57.2671H39V58.2671H40V57.2671Z" fill="#3F1F78"/>
                        <path d="M41 57.274H40V58.274H41V57.274Z" fill="#3F1F78"/>
                        <path d="M42 57.2808H41V58.2808H42V57.2808Z" fill="#3F1F78"/>
                        <path d="M43 57.2877H42V58.2877H43V57.2877Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M44 57.2945H43V58.2945H44V57.2945Z" fill="#402077" fill-opacity="0.560784"/>
                        <path d="M45 57.3014H44V58.3014H45V57.3014Z" fill="#402076" fill-opacity="0.313726"/>
                        <path d="M46 57.3082H45V58.3082H46V57.3082Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M58 57.3904H57V58.3904H58V57.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 57.3973H58V58.3973H59V57.3973Z" fill="#3F1F78"/>
                        <path d="M60 57.4041H59V58.4041H60V57.4041Z" fill="#3F1F78"/>
                        <path d="M61 57.411H60V58.411H61V57.411Z" fill="#3F1F78"/>
                        <path d="M62 57.4178H61V58.4178H62V57.4178Z" fill="#3F1F78"/>
                        <path d="M63 57.4247H62V58.4247H63V57.4247Z" fill="#3F1F78"/>
                        <path d="M64 57.4315H63V58.4315H64V57.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M71 57.4795H70V58.4795H71V57.4795Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M72 57.4863H71V58.4863H72V57.4863Z" fill="#3F1F78"/>
                        <path d="M73 57.4931H72V58.4931H73V57.4931Z" fill="#3F1F78"/>
                        <path d="M74 57.5H73V58.5H74V57.5Z" fill="#3F1F78"/>
                        <path d="M75 57.5069H74V58.5069H75V57.5069Z" fill="#3F1F78"/>
                        <path d="M76 57.5137H75V58.5137H76V57.5137Z" fill="#3F1F78"/>
                        <path d="M77 57.5205H76V58.5205H77V57.5205Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M80 57.5411H79V58.5411H80V57.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 57.5479H80V58.5479H81V57.5479Z" fill="#3F1F78"/>
                        <path d="M82 57.5548H81V58.5548H82V57.5548Z" fill="#3F1F78"/>
                        <path d="M83 57.5616H82V58.5616H83V57.5616Z" fill="#3F1F78"/>
                        <path d="M84 57.5685H83V58.5685H84V57.5685Z" fill="#3F1F78"/>
                        <path d="M85 57.5753H84V58.5753H85V57.5753Z" fill="#3F1F78"/>
                        <path d="M86 57.5822H85V58.5822H86V57.5822Z" fill="#3F1F78"/>
                        <path d="M87 57.589H86V58.589H87V57.589Z" fill="#3F1F78"/>
                        <path d="M88 57.5959H87V58.5959H88V57.5959Z" fill="#3F1F78"/>
                        <path d="M89 57.6027H88V58.6027H89V57.6027Z" fill="#3F1F78"/>
                        <path d="M90 57.6096H89V58.6096H90V57.6096Z" fill="#3F1F78"/>
                        <path d="M91 57.6164H90V58.6164H91V57.6164Z" fill="#3F1F78"/>
                        <path d="M92 57.6233H91V58.6233H92V57.6233Z" fill="#3F1F78"/>
                        <path d="M93 57.6301H92V58.6301H93V57.6301Z" fill="#3F1F78"/>
                        <path d="M94 57.637H93V58.637H94V57.637Z" fill="#3F1F78"/>
                        <path d="M95 57.6438H94V58.6438H95V57.6438Z" fill="#3F1F78"/>
                        <path d="M96 57.6507H95V58.6507H96V57.6507Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M97 57.6575H96V58.6575H97V57.6575Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M101 57.6849H100V58.6849H101V57.6849Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M102 57.6918H101V58.6918H102V57.6918Z" fill="#3F1F78"/>
                        <path d="M103 57.6986H102V58.6986H103V57.6986Z" fill="#3F1F78"/>
                        <path d="M104 57.7055H103V58.7055H104V57.7055Z" fill="#3F1F78"/>
                        <path d="M105 57.7123H104V58.7123H105V57.7123Z" fill="#3F1F78"/>
                        <path d="M106 57.7192H105V58.7192H106V57.7192Z" fill="#3F1F78"/>
                        <path d="M107 57.726H106V58.726H107V57.726Z" fill="#3F1F77" fill-opacity="0.937255"/>
                        <path d="M108 57.7329H107V58.7329H108V57.7329Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M118 57.8014H117V58.8014H118V57.8014Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M119 57.8082H118V58.8082H119V57.8082Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M120 57.8151H119V58.8151H120V57.8151Z" fill="#3F1F78"/>
                        <path d="M121 57.8219H120V58.8219H121V57.8219Z" fill="#3F1F78"/>
                        <path d="M122 57.8288H121V58.8288H122V57.8288Z" fill="#3F1F78"/>
                        <path d="M123 57.8356H122V58.8356H123V57.8356Z" fill="#3F1F78"/>
                        <path d="M124 57.8425H123V58.8425H124V57.8425Z" fill="#3F1F78"/>
                        <path d="M125 57.8493H124V58.8493H125V57.8493Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M128 57.8699H127V58.8699H128V57.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 57.8767H128V58.8767H129V57.8767Z" fill="#3F1F78"/>
                        <path d="M130 57.8836H129V58.8836H130V57.8836Z" fill="#3F1F78"/>
                        <path d="M131 57.8904H130V58.8904H131V57.8904Z" fill="#3F1F78"/>
                        <path d="M132 57.8973H131V58.8973H132V57.8973Z" fill="#3F1F78"/>
                        <path d="M133 57.9041H132V58.9041H133V57.9041Z" fill="#3F1F78"/>
                        <path d="M134 57.911H133V58.911H134V57.911Z" fill="#3F1F78"/>
                        <path d="M135 57.9178H134V58.9178H135V57.9178Z" fill="#3F1F78"/>
                        <path d="M136 57.9247H135V58.9247H136V57.9247Z" fill="#3F1F78"/>
                        <path d="M137 57.9315H136V58.9315H137V57.9315Z" fill="#3F1F78"/>
                        <path d="M138 57.9384H137V58.9384H138V57.9384Z" fill="#3F1F78"/>
                        <path d="M139 57.9452H138V58.9452H139V57.9452Z" fill="#3F1F78"/>
                        <path d="M140 57.9521H139V58.9521H140V57.9521Z" fill="#3F1F78"/>
                        <path d="M141 57.9589H140V58.9589H141V57.9589Z" fill="#3F1F78"/>
                        <path d="M142 57.9658H141V58.9658H142V57.9658Z" fill="#3F1F78"/>
                        <path d="M143 57.9726H142V58.9726H143V57.9726Z" fill="#3F1F78"/>
                        <path d="M144 57.9795H143V58.9795H144V57.9795Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M23 58.1507H22V59.1507H23V58.1507Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M24 58.1575H23V59.1575H24V58.1575Z" fill="#3F1F78"/>
                        <path d="M25 58.1644H24V59.1644H25V58.1644Z" fill="#3F1F78"/>
                        <path d="M26 58.1712H25V59.1712H26V58.1712Z" fill="#3F1F78"/>
                        <path d="M27 58.1781H26V59.1781H27V58.1781Z" fill="#3F1F78"/>
                        <path d="M28 58.1849H27V59.1849H28V58.1849Z" fill="#3F1F78"/>
                        <path d="M29 58.1918H28V59.1918H29V58.1918Z" fill="#3F1F78"/>
                        <path d="M30 58.1986H29V59.1986H30V58.1986Z" fill="#3F1F78"/>
                        <path d="M31 58.2055H30V59.2055H31V58.2055Z" fill="#3F1F78"/>
                        <path d="M32 58.2123H31V59.2123H32V58.2123Z" fill="#3F1F78"/>
                        <path d="M33 58.2192H32V59.2192H33V58.2192Z" fill="#3F1F78"/>
                        <path d="M34 58.226H33V59.226H34V58.226Z" fill="#3F1F78"/>
                        <path d="M35 58.2329H34V59.2329H35V58.2329Z" fill="#3F1F78"/>
                        <path d="M36 58.2397H35V59.2397H36V58.2397Z" fill="#3F1F78"/>
                        <path d="M37 58.2466H36V59.2466H37V58.2466Z" fill="#3F1F78"/>
                        <path d="M38 58.2534H37V59.2534H38V58.2534Z" fill="#3F1F78"/>
                        <path d="M39 58.2603H38V59.2603H39V58.2603Z" fill="#3F1F78"/>
                        <path d="M40 58.2671H39V59.2671H40V58.2671Z" fill="#3F1F78"/>
                        <path d="M41 58.274H40V59.274H41V58.274Z" fill="#3F1F78"/>
                        <path d="M42 58.2808H41V59.2808H42V58.2808Z" fill="#3F1F78"/>
                        <path d="M43 58.2877H42V59.2877H43V58.2877Z" fill="#3F1F78"/>
                        <path d="M44 58.2945H43V59.2945H44V58.2945Z" fill="#3F1F78"/>
                        <path d="M45 58.3014H44V59.3014H45V58.3014Z" fill="#3F1F78"/>
                        <path d="M46 58.3082H45V59.3082H46V58.3082Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M58 58.3904H57V59.3904H58V58.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 58.3973H58V59.3973H59V58.3973Z" fill="#3F1F78"/>
                        <path d="M60 58.4041H59V59.4041H60V58.4041Z" fill="#3F1F78"/>
                        <path d="M61 58.411H60V59.411H61V58.411Z" fill="#3F1F78"/>
                        <path d="M62 58.4178H61V59.4178H62V58.4178Z" fill="#3F1F78"/>
                        <path d="M63 58.4247H62V59.4247H63V58.4247Z" fill="#3F1F78"/>
                        <path d="M64 58.4315H63V59.4315H64V58.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M70 58.4726H69V59.4726H70V58.4726Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M71 58.4795H70V59.4795H71V58.4795Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M72 58.4863H71V59.4863H72V58.4863Z" fill="#3F1F78"/>
                        <path d="M73 58.4931H72V59.4931H73V58.4931Z" fill="#3F1F78"/>
                        <path d="M74 58.5H73V59.5H74V58.5Z" fill="#3F1F78"/>
                        <path d="M75 58.5069H74V59.5069H75V58.5069Z" fill="#3F1F78"/>
                        <path d="M76 58.5137H75V59.5137H76V58.5137Z" fill="#3F1F78"/>
                        <path d="M77 58.5205H76V59.5205H77V58.5205Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M80 58.5411H79V59.5411H80V58.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 58.5479H80V59.5479H81V58.5479Z" fill="#3F1F78"/>
                        <path d="M82 58.5548H81V59.5548H82V58.5548Z" fill="#3F1F78"/>
                        <path d="M83 58.5616H82V59.5616H83V58.5616Z" fill="#3F1F78"/>
                        <path d="M84 58.5685H83V59.5685H84V58.5685Z" fill="#3F1F78"/>
                        <path d="M85 58.5753H84V59.5753H85V58.5753Z" fill="#3F1F78"/>
                        <path d="M86 58.5822H85V59.5822H86V58.5822Z" fill="#3F1F78"/>
                        <path d="M87 58.589H86V59.589H87V58.589Z" fill="#3F1F78"/>
                        <path d="M88 58.5959H87V59.5959H88V58.5959Z" fill="#3F1F78"/>
                        <path d="M89 58.6027H88V59.6027H89V58.6027Z" fill="#3F1F78"/>
                        <path d="M90 58.6096H89V59.6096H90V58.6096Z" fill="#3F1F78"/>
                        <path d="M91 58.6164H90V59.6164H91V58.6164Z" fill="#3F1F78"/>
                        <path d="M92 58.6233H91V59.6233H92V58.6233Z" fill="#3F1F78"/>
                        <path d="M93 58.6301H92V59.6301H93V58.6301Z" fill="#3F1F78"/>
                        <path d="M94 58.637H93V59.637H94V58.637Z" fill="#3F1F78"/>
                        <path d="M95 58.6438H94V59.6438H95V58.6438Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M96 58.6507H95V59.6507H96V58.6507Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M101 58.6849H100V59.6849H101V58.6849Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M102 58.6918H101V59.6918H102V58.6918Z" fill="#3F1F78"/>
                        <path d="M103 58.6986H102V59.6986H103V58.6986Z" fill="#3F1F78"/>
                        <path d="M104 58.7055H103V59.7055H104V58.7055Z" fill="#3F1F78"/>
                        <path d="M105 58.7123H104V59.7123H105V58.7123Z" fill="#3F1F78"/>
                        <path d="M106 58.7192H105V59.7192H106V58.7192Z" fill="#3F1F78"/>
                        <path d="M107 58.726H106V59.726H107V58.726Z" fill="#3F1F78"/>
                        <path d="M108 58.7329H107V59.7329H108V58.7329Z" fill="#3E2077" fill-opacity="0.560784"/>
                        <path d="M118 58.8014H117V59.8014H118V58.8014Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M119 58.8082H118V59.8082H119V58.8082Z" fill="#3F1F78"/>
                        <path d="M120 58.8151H119V59.8151H120V58.8151Z" fill="#3F1F78"/>
                        <path d="M121 58.8219H120V59.8219H121V58.8219Z" fill="#3F1F78"/>
                        <path d="M122 58.8288H121V59.8288H122V58.8288Z" fill="#3F1F78"/>
                        <path d="M123 58.8356H122V59.8356H123V58.8356Z" fill="#3F1F78"/>
                        <path d="M124 58.8425H123V59.8425H124V58.8425Z" fill="#3F1F78"/>
                        <path d="M125 58.8493H124V59.8493H125V58.8493Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M128 58.8699H127V59.8699H128V58.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 58.8767H128V59.8767H129V58.8767Z" fill="#3F1F78"/>
                        <path d="M130 58.8836H129V59.8836H130V58.8836Z" fill="#3F1F78"/>
                        <path d="M131 58.8904H130V59.8904H131V58.8904Z" fill="#3F1F78"/>
                        <path d="M132 58.8973H131V59.8973H132V58.8973Z" fill="#3F1F78"/>
                        <path d="M133 58.9041H132V59.9041H133V58.9041Z" fill="#3F1F78"/>
                        <path d="M134 58.911H133V59.911H134V58.911Z" fill="#3F1F78"/>
                        <path d="M135 58.9178H134V59.9178H135V58.9178Z" fill="#3F1F78"/>
                        <path d="M136 58.9247H135V59.9247H136V58.9247Z" fill="#3F1F78"/>
                        <path d="M137 58.9315H136V59.9315H137V58.9315Z" fill="#3F1F78"/>
                        <path d="M138 58.9384H137V59.9384H138V58.9384Z" fill="#3F1F78"/>
                        <path d="M139 58.9452H138V59.9452H139V58.9452Z" fill="#3F1F78"/>
                        <path d="M140 58.9521H139V59.9521H140V58.9521Z" fill="#3F1F78"/>
                        <path d="M141 58.9589H140V59.9589H141V58.9589Z" fill="#3F1F78"/>
                        <path d="M142 58.9658H141V59.9658H142V58.9658Z" fill="#3F1F78"/>
                        <path d="M143 58.9726H142V59.9726H143V58.9726Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M24 59.1575H23V60.1575H24V59.1575Z" fill="#401F78" fill-opacity="0.87451"/>
                        <path d="M25 59.1644H24V60.1644H25V59.1644Z" fill="#3F1F78"/>
                        <path d="M26 59.1712H25V60.1712H26V59.1712Z" fill="#3F1F78"/>
                        <path d="M27 59.1781H26V60.1781H27V59.1781Z" fill="#3F1F78"/>
                        <path d="M28 59.1849H27V60.1849H28V59.1849Z" fill="#3F1F78"/>
                        <path d="M29 59.1918H28V60.1918H29V59.1918Z" fill="#3F1F78"/>
                        <path d="M30 59.1986H29V60.1986H30V59.1986Z" fill="#3F1F78"/>
                        <path d="M31 59.2055H30V60.2055H31V59.2055Z" fill="#3F1F78"/>
                        <path d="M32 59.2123H31V60.2123H32V59.2123Z" fill="#3F1F78"/>
                        <path d="M33 59.2192H32V60.2192H33V59.2192Z" fill="#3F1F78"/>
                        <path d="M34 59.226H33V60.226H34V59.226Z" fill="#3F1F78"/>
                        <path d="M35 59.2329H34V60.2329H35V59.2329Z" fill="#3F1F78"/>
                        <path d="M36 59.2397H35V60.2397H36V59.2397Z" fill="#3F1F78"/>
                        <path d="M37 59.2466H36V60.2466H37V59.2466Z" fill="#3F1F78"/>
                        <path d="M38 59.2534H37V60.2534H38V59.2534Z" fill="#3F1F78"/>
                        <path d="M39 59.2603H38V60.2603H39V59.2603Z" fill="#3F1F78"/>
                        <path d="M40 59.2671H39V60.2671H40V59.2671Z" fill="#3F1F78"/>
                        <path d="M41 59.274H40V60.274H41V59.274Z" fill="#3F1F78"/>
                        <path d="M42 59.2808H41V60.2808H42V59.2808Z" fill="#3F1F78"/>
                        <path d="M43 59.2877H42V60.2877H43V59.2877Z" fill="#3F1F78"/>
                        <path d="M44 59.2945H43V60.2945H44V59.2945Z" fill="#3F1F78"/>
                        <path d="M45 59.3014H44V60.3014H45V59.3014Z" fill="#3F1F78"/>
                        <path d="M46 59.3082H45V60.3082H46V59.3082Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M58 59.3904H57V60.3904H58V59.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 59.3973H58V60.3973H59V59.3973Z" fill="#3F1F78"/>
                        <path d="M60 59.4041H59V60.4041H60V59.4041Z" fill="#3F1F78"/>
                        <path d="M61 59.411H60V60.411H61V59.411Z" fill="#3F1F78"/>
                        <path d="M62 59.4178H61V60.4178H62V59.4178Z" fill="#3F1F78"/>
                        <path d="M63 59.4247H62V60.4247H63V59.4247Z" fill="#3F1F78"/>
                        <path d="M64 59.4315H63V60.4315H64V59.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M69 59.4658H68V60.4658H69V59.4658Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M70 59.4726H69V60.4726H70V59.4726Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M71 59.4795H70V60.4795H71V59.4795Z" fill="#3F1F78"/>
                        <path d="M72 59.4863H71V60.4863H72V59.4863Z" fill="#3F1F78"/>
                        <path d="M73 59.4931H72V60.4931H73V59.4931Z" fill="#3F1F78"/>
                        <path d="M74 59.5H73V60.5H74V59.5Z" fill="#3F1F78"/>
                        <path d="M75 59.5069H74V60.5069H75V59.5069Z" fill="#3F1F78"/>
                        <path d="M76 59.5137H75V60.5137H76V59.5137Z" fill="#3F1F78"/>
                        <path d="M77 59.5205H76V60.5205H77V59.5205Z" fill="#412077" fill-opacity="0.309804"/>
                        <path d="M80 59.5411H79V60.5411H80V59.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 59.5479H80V60.5479H81V59.5479Z" fill="#3F1F78"/>
                        <path d="M82 59.5548H81V60.5548H82V59.5548Z" fill="#3F1F78"/>
                        <path d="M83 59.5616H82V60.5616H83V59.5616Z" fill="#3F1F78"/>
                        <path d="M84 59.5685H83V60.5685H84V59.5685Z" fill="#3F1F78"/>
                        <path d="M85 59.5753H84V60.5753H85V59.5753Z" fill="#3F1F78"/>
                        <path d="M86 59.5822H85V60.5822H86V59.5822Z" fill="#3F1F78"/>
                        <path d="M87 59.589H86V60.589H87V59.589Z" fill="#3F1F78"/>
                        <path d="M88 59.5959H87V60.5959H88V59.5959Z" fill="#3F1F78"/>
                        <path d="M89 59.6027H88V60.6027H89V59.6027Z" fill="#3F1F78"/>
                        <path d="M90 59.6096H89V60.6096H90V59.6096Z" fill="#3F1F78"/>
                        <path d="M91 59.6164H90V60.6164H91V59.6164Z" fill="#3F1F78"/>
                        <path d="M92 59.6233H91V60.6233H92V59.6233Z" fill="#3F1F78"/>
                        <path d="M93 59.6301H92V60.6301H93V59.6301Z" fill="#3F1F78"/>
                        <path d="M94 59.637H93V60.637H94V59.637Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M95 59.6438H94V60.6438H95V59.6438Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M102 59.6918H101V60.6918H102V59.6918Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M103 59.6986H102V60.6986H103V59.6986Z" fill="#3F1F78"/>
                        <path d="M104 59.7055H103V60.7055H104V59.7055Z" fill="#3F1F78"/>
                        <path d="M105 59.7123H104V60.7123H105V59.7123Z" fill="#3F1F78"/>
                        <path d="M106 59.7192H105V60.7192H106V59.7192Z" fill="#3F1F78"/>
                        <path d="M107 59.726H106V60.726H107V59.726Z" fill="#3F1F78"/>
                        <path d="M108 59.7329H107V60.7329H108V59.7329Z" fill="#3F1F78"/>
                        <path d="M109 59.7397H108V60.7397H109V59.7397Z" fill="#401E78" fill-opacity="0.501961"/>
                        <path d="M117 59.7945H116V60.7945H117V59.7945Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M118 59.8014H117V60.8014H118V59.8014Z" fill="#3F1F78"/>
                        <path d="M119 59.8082H118V60.8082H119V59.8082Z" fill="#3F1F78"/>
                        <path d="M120 59.8151H119V60.8151H120V59.8151Z" fill="#3F1F78"/>
                        <path d="M121 59.8219H120V60.8219H121V59.8219Z" fill="#3F1F78"/>
                        <path d="M122 59.8288H121V60.8288H122V59.8288Z" fill="#3F1F78"/>
                        <path d="M123 59.8356H122V60.8356H123V59.8356Z" fill="#3F1F78"/>
                        <path d="M124 59.8425H123V60.8425H124V59.8425Z" fill="#3F1F77" fill-opacity="0.811765"/>
                        <path d="M128 59.8699H127V60.8699H128V59.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 59.8767H128V60.8767H129V59.8767Z" fill="#3F1F78"/>
                        <path d="M130 59.8836H129V60.8836H130V59.8836Z" fill="#3F1F78"/>
                        <path d="M131 59.8904H130V60.8904H131V59.8904Z" fill="#3F1F78"/>
                        <path d="M132 59.8973H131V60.8973H132V59.8973Z" fill="#3F1F78"/>
                        <path d="M133 59.9041H132V60.9041H133V59.9041Z" fill="#3F1F78"/>
                        <path d="M134 59.911H133V60.911H134V59.911Z" fill="#3F1F78"/>
                        <path d="M135 59.9178H134V60.9178H135V59.9178Z" fill="#3F1F78"/>
                        <path d="M136 59.9247H135V60.9247H136V59.9247Z" fill="#3F1F78"/>
                        <path d="M137 59.9315H136V60.9315H137V59.9315Z" fill="#3F1F78"/>
                        <path d="M138 59.9384H137V60.9384H138V59.9384Z" fill="#3F1F78"/>
                        <path d="M139 59.9452H138V60.9452H139V59.9452Z" fill="#3F1F78"/>
                        <path d="M140 59.9521H139V60.9521H140V59.9521Z" fill="#3F1F78"/>
                        <path d="M141 59.9589H140V60.9589H141V59.9589Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M142 59.9658H141V60.9658H142V59.9658Z" fill="#3E1E77" fill-opacity="0.435294"/>
                        <path d="M24 60.1575H23V61.1575H24V60.1575Z" fill="#402079" fill-opacity="0.560784"/>
                        <path d="M25 60.1644H24V61.1644H25V60.1644Z" fill="#3F1F78"/>
                        <path d="M26 60.1712H25V61.1712H26V60.1712Z" fill="#3F1F78"/>
                        <path d="M27 60.1781H26V61.1781H27V60.1781Z" fill="#3F1F78"/>
                        <path d="M28 60.1849H27V61.1849H28V60.1849Z" fill="#3F1F78"/>
                        <path d="M29 60.1918H28V61.1918H29V60.1918Z" fill="#3F1F78"/>
                        <path d="M30 60.1986H29V61.1986H30V60.1986Z" fill="#3F1F78"/>
                        <path d="M31 60.2055H30V61.2055H31V60.2055Z" fill="#3F1F78"/>
                        <path d="M32 60.2123H31V61.2123H32V60.2123Z" fill="#3F1F78"/>
                        <path d="M33 60.2192H32V61.2192H33V60.2192Z" fill="#3F1F78"/>
                        <path d="M34 60.226H33V61.226H34V60.226Z" fill="#3F1F78"/>
                        <path d="M35 60.2329H34V61.2329H35V60.2329Z" fill="#3F1F78"/>
                        <path d="M36 60.2397H35V61.2397H36V60.2397Z" fill="#3F1F78"/>
                        <path d="M37 60.2466H36V61.2466H37V60.2466Z" fill="#3F1F78"/>
                        <path d="M38 60.2534H37V61.2534H38V60.2534Z" fill="#3F1F78"/>
                        <path d="M39 60.2603H38V61.2603H39V60.2603Z" fill="#3F1F78"/>
                        <path d="M40 60.2671H39V61.2671H40V60.2671Z" fill="#3F1F78"/>
                        <path d="M41 60.274H40V61.274H41V60.274Z" fill="#3F1F78"/>
                        <path d="M42 60.2808H41V61.2808H42V60.2808Z" fill="#3F1F78"/>
                        <path d="M43 60.2877H42V61.2877H43V60.2877Z" fill="#3F1F78"/>
                        <path d="M44 60.2945H43V61.2945H44V60.2945Z" fill="#3F1F78"/>
                        <path d="M45 60.3014H44V61.3014H45V60.3014Z" fill="#3F1F78"/>
                        <path d="M46 60.3082H45V61.3082H46V60.3082Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M58 60.3904H57V61.3904H58V60.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 60.3973H58V61.3973H59V60.3973Z" fill="#3F1F78"/>
                        <path d="M60 60.4041H59V61.4041H60V60.4041Z" fill="#3F1F78"/>
                        <path d="M61 60.411H60V61.411H61V60.411Z" fill="#3F1F78"/>
                        <path d="M62 60.4178H61V61.4178H62V60.4178Z" fill="#3F1F78"/>
                        <path d="M63 60.4247H62V61.4247H63V60.4247Z" fill="#3F1F78"/>
                        <path d="M64 60.4315H63V61.4315H64V60.4315Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M66 60.4452H65V61.4452H66V60.4452Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M67 60.4521H66V61.4521H67V60.4521Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M68 60.4589H67V61.4589H68V60.4589Z" fill="#402078" fill-opacity="0.501961"/>
                        <path d="M69 60.4658H68V61.4658H69V60.4658Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M70 60.4726H69V61.4726H70V60.4726Z" fill="#3F1F78"/>
                        <path d="M71 60.4795H70V61.4795H71V60.4795Z" fill="#3F1F78"/>
                        <path d="M72 60.4863H71V61.4863H72V60.4863Z" fill="#3F1F78"/>
                        <path d="M73 60.4931H72V61.4931H73V60.4931Z" fill="#3F1F78"/>
                        <path d="M74 60.5H73V61.5H74V60.5Z" fill="#3F1F78"/>
                        <path d="M75 60.5069H74V61.5069H75V60.5069Z" fill="#3F1F78"/>
                        <path d="M76 60.5137H75V61.5137H76V60.5137Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M80 60.5411H79V61.5411H80V60.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 60.5479H80V61.5479H81V60.5479Z" fill="#3F1F78"/>
                        <path d="M82 60.5548H81V61.5548H82V60.5548Z" fill="#3F1F78"/>
                        <path d="M83 60.5616H82V61.5616H83V60.5616Z" fill="#3F1F78"/>
                        <path d="M84 60.5685H83V61.5685H84V60.5685Z" fill="#3F1F78"/>
                        <path d="M85 60.5753H84V61.5753H85V60.5753Z" fill="#3F1F78"/>
                        <path d="M86 60.5822H85V61.5822H86V60.5822Z" fill="#3F1F78"/>
                        <path d="M87 60.589H86V61.589H87V60.589Z" fill="#3F1F78"/>
                        <path d="M88 60.5959H87V61.5959H88V60.5959Z" fill="#3F1F78"/>
                        <path d="M89 60.6027H88V61.6027H89V60.6027Z" fill="#3F1F78"/>
                        <path d="M90 60.6096H89V61.6096H90V60.6096Z" fill="#3F1F78"/>
                        <path d="M91 60.6164H90V61.6164H91V60.6164Z" fill="#3F1F78"/>
                        <path d="M92 60.6233H91V61.6233H92V60.6233Z" fill="#3F1F78"/>
                        <path d="M93 60.6301H92V61.6301H93V60.6301Z" fill="#3F1F78"/>
                        <path d="M94 60.637H93V61.637H94V60.637Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M95 60.6438H94V61.6438H95V60.6438Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M102 60.6918H101V61.6918H102V60.6918Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M103 60.6986H102V61.6986H103V60.6986Z" fill="#3F1F78"/>
                        <path d="M104 60.7055H103V61.7055H104V60.7055Z" fill="#3F1F78"/>
                        <path d="M105 60.7123H104V61.7123H105V60.7123Z" fill="#3F1F78"/>
                        <path d="M106 60.7192H105V61.7192H106V60.7192Z" fill="#3F1F78"/>
                        <path d="M107 60.726H106V61.726H107V60.726Z" fill="#3F1F78"/>
                        <path d="M108 60.7329H107V61.7329H108V60.7329Z" fill="#3F1F78"/>
                        <path d="M109 60.7397H108V61.7397H109V60.7397Z" fill="#3F1F78"/>
                        <path d="M110 60.7466H109V61.7466H110V60.7466Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M111 60.7534H110V61.7534H111V60.7534Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M112 60.7603H111V61.7603H112V60.7603Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M114 60.774H113V61.774H114V60.774Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M115 60.7808H114V61.7808H115V60.7808Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M116 60.7877H115V61.7877H116V60.7877Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M117 60.7945H116V61.7945H117V60.7945Z" fill="#3F1F78"/>
                        <path d="M118 60.8014H117V61.8014H118V60.8014Z" fill="#3F1F78"/>
                        <path d="M119 60.8082H118V61.8082H119V60.8082Z" fill="#3F1F78"/>
                        <path d="M120 60.8151H119V61.8151H120V60.8151Z" fill="#3F1F78"/>
                        <path d="M121 60.8219H120V61.8219H121V60.8219Z" fill="#3F1F78"/>
                        <path d="M122 60.8288H121V61.8288H122V60.8288Z" fill="#3F1F78"/>
                        <path d="M123 60.8356H122V61.8356H123V60.8356Z" fill="#3F1F78"/>
                        <path d="M124 60.8425H123V61.8425H124V60.8425Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M128 60.8699H127V61.8699H128V60.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 60.8767H128V61.8767H129V60.8767Z" fill="#3F1F78"/>
                        <path d="M130 60.8836H129V61.8836H130V60.8836Z" fill="#3F1F78"/>
                        <path d="M131 60.8904H130V61.8904H131V60.8904Z" fill="#3F1F78"/>
                        <path d="M132 60.8973H131V61.8973H132V60.8973Z" fill="#3F1F78"/>
                        <path d="M133 60.9041H132V61.9041H133V60.9041Z" fill="#3F1F78"/>
                        <path d="M134 60.911H133V61.911H134V60.911Z" fill="#3F1F78"/>
                        <path d="M135 60.9178H134V61.9178H135V60.9178Z" fill="#3F1F78"/>
                        <path d="M136 60.9247H135V61.9247H136V60.9247Z" fill="#3F1F78"/>
                        <path d="M137 60.9315H136V61.9315H137V60.9315Z" fill="#3F1F78"/>
                        <path d="M138 60.9384H137V61.9384H138V60.9384Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M139 60.9452H138V61.9452H139V60.9452Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M140 60.9521H139V61.9521H140V60.9521Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M141 60.9589H140V61.9589H141V60.9589Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M24 61.1575H23V62.1575H24V61.1575Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M25 61.1644H24V62.1644H25V61.1644Z" fill="#3F1F78"/>
                        <path d="M26 61.1712H25V62.1712H26V61.1712Z" fill="#3F1F78"/>
                        <path d="M27 61.1781H26V62.1781H27V61.1781Z" fill="#3F1F78"/>
                        <path d="M28 61.1849H27V62.1849H28V61.1849Z" fill="#3F1F78"/>
                        <path d="M29 61.1918H28V62.1918H29V61.1918Z" fill="#3F1F78"/>
                        <path d="M30 61.1986H29V62.1986H30V61.1986Z" fill="#3F1F78"/>
                        <path d="M31 61.2055H30V62.2055H31V61.2055Z" fill="#3F1F78"/>
                        <path d="M32 61.2123H31V62.2123H32V61.2123Z" fill="#3F1F78"/>
                        <path d="M33 61.2192H32V62.2192H33V61.2192Z" fill="#3F1F78"/>
                        <path d="M34 61.226H33V62.226H34V61.226Z" fill="#3F1F78"/>
                        <path d="M35 61.2329H34V62.2329H35V61.2329Z" fill="#3F1F78"/>
                        <path d="M36 61.2397H35V62.2397H36V61.2397Z" fill="#3F1F78"/>
                        <path d="M37 61.2466H36V62.2466H37V61.2466Z" fill="#3F1F78"/>
                        <path d="M38 61.2534H37V62.2534H38V61.2534Z" fill="#3F1F78"/>
                        <path d="M39 61.2603H38V62.2603H39V61.2603Z" fill="#3F1F78"/>
                        <path d="M40 61.2671H39V62.2671H40V61.2671Z" fill="#3F1F78"/>
                        <path d="M41 61.274H40V62.274H41V61.274Z" fill="#3F1F78"/>
                        <path d="M42 61.2808H41V62.2808H42V61.2808Z" fill="#3F1F78"/>
                        <path d="M43 61.2877H42V62.2877H43V61.2877Z" fill="#3F1F78"/>
                        <path d="M44 61.2945H43V62.2945H44V61.2945Z" fill="#3F1F78"/>
                        <path d="M45 61.3014H44V62.3014H45V61.3014Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M58 61.3904H57V62.3904H58V61.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 61.3973H58V62.3973H59V61.3973Z" fill="#3F1F78"/>
                        <path d="M60 61.4041H59V62.4041H60V61.4041Z" fill="#3F1F78"/>
                        <path d="M61 61.411H60V62.411H61V61.411Z" fill="#3F1F78"/>
                        <path d="M62 61.4178H61V62.4178H62V61.4178Z" fill="#3F1F78"/>
                        <path d="M63 61.4247H62V62.4247H63V61.4247Z" fill="#3F1F78"/>
                        <path d="M64 61.4315H63V62.4315H64V61.4315Z" fill="#3F1F78"/>
                        <path d="M65 61.4384H64V62.4384H65V61.4384Z" fill="#3F1F78"/>
                        <path d="M66 61.4452H65V62.4452H66V61.4452Z" fill="#3F1F78"/>
                        <path d="M67 61.4521H66V62.4521H67V61.4521Z" fill="#3F1F78"/>
                        <path d="M68 61.4589H67V62.4589H68V61.4589Z" fill="#3F1F78"/>
                        <path d="M69 61.4658H68V62.4658H69V61.4658Z" fill="#3F1F78"/>
                        <path d="M70 61.4726H69V62.4726H70V61.4726Z" fill="#3F1F78"/>
                        <path d="M71 61.4795H70V62.4795H71V61.4795Z" fill="#3F1F78"/>
                        <path d="M72 61.4863H71V62.4863H72V61.4863Z" fill="#3F1F78"/>
                        <path d="M73 61.4931H72V62.4931H73V61.4931Z" fill="#3F1F78"/>
                        <path d="M74 61.5H73V62.5H74V61.5Z" fill="#3F1F78"/>
                        <path d="M75 61.5069H74V62.5069H75V61.5069Z" fill="#3F1F78"/>
                        <path d="M76 61.5137H75V62.5137H76V61.5137Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M80 61.5411H79V62.5411H80V61.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 61.5479H80V62.5479H81V61.5479Z" fill="#3F1F78"/>
                        <path d="M82 61.5548H81V62.5548H82V61.5548Z" fill="#3F1F78"/>
                        <path d="M83 61.5616H82V62.5616H83V61.5616Z" fill="#3F1F78"/>
                        <path d="M84 61.5685H83V62.5685H84V61.5685Z" fill="#3F1F78"/>
                        <path d="M85 61.5753H84V62.5753H85V61.5753Z" fill="#3F1F78"/>
                        <path d="M86 61.5822H85V62.5822H86V61.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M87 61.589H86V62.589H87V61.589Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M88 61.5959H87V62.5959H88V61.5959Z" fill="#3F1F78"/>
                        <path d="M89 61.6027H88V62.6027H89V61.6027Z" fill="#3F1F78"/>
                        <path d="M90 61.6096H89V62.6096H90V61.6096Z" fill="#3F1F78"/>
                        <path d="M91 61.6164H90V62.6164H91V61.6164Z" fill="#3F1F78"/>
                        <path d="M92 61.6233H91V62.6233H92V61.6233Z" fill="#3F1F78"/>
                        <path d="M93 61.6301H92V62.6301H93V61.6301Z" fill="#3F1F78"/>
                        <path d="M94 61.637H93V62.637H94V61.637Z" fill="#3F1F78"/>
                        <path d="M95 61.6438H94V62.6438H95V61.6438Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M96 61.6507H95V62.6507H96V61.6507Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M103 61.6986H102V62.6986H103V61.6986Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M104 61.7055H103V62.7055H104V61.7055Z" fill="#3F1F78"/>
                        <path d="M105 61.7123H104V62.7123H105V61.7123Z" fill="#3F1F78"/>
                        <path d="M106 61.7192H105V62.7192H106V61.7192Z" fill="#3F1F78"/>
                        <path d="M107 61.726H106V62.726H107V61.726Z" fill="#3F1F78"/>
                        <path d="M108 61.7329H107V62.7329H108V61.7329Z" fill="#3F1F78"/>
                        <path d="M109 61.7397H108V62.7397H109V61.7397Z" fill="#3F1F78"/>
                        <path d="M110 61.7466H109V62.7466H110V61.7466Z" fill="#3F1F78"/>
                        <path d="M111 61.7534H110V62.7534H111V61.7534Z" fill="#3F1F78"/>
                        <path d="M112 61.7603H111V62.7603H112V61.7603Z" fill="#3F1F78"/>
                        <path d="M113 61.7671H112V62.7671H113V61.7671Z" fill="#3F1F78"/>
                        <path d="M114 61.774H113V62.774H114V61.774Z" fill="#3F1F78"/>
                        <path d="M115 61.7808H114V62.7808H115V61.7808Z" fill="#3F1F78"/>
                        <path d="M116 61.7877H115V62.7877H116V61.7877Z" fill="#3F1F78"/>
                        <path d="M117 61.7945H116V62.7945H117V61.7945Z" fill="#3F1F78"/>
                        <path d="M118 61.8014H117V62.8014H118V61.8014Z" fill="#3F1F78"/>
                        <path d="M119 61.8082H118V62.8082H119V61.8082Z" fill="#3F1F78"/>
                        <path d="M120 61.8151H119V62.8151H120V61.8151Z" fill="#3F1F78"/>
                        <path d="M121 61.8219H120V62.8219H121V61.8219Z" fill="#3F1F78"/>
                        <path d="M122 61.8288H121V62.8288H122V61.8288Z" fill="#3F1F78"/>
                        <path d="M123 61.8356H122V62.8356H123V61.8356Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M128 61.8699H127V62.8699H128V61.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 61.8767H128V62.8767H129V61.8767Z" fill="#3F1F78"/>
                        <path d="M130 61.8836H129V62.8836H130V61.8836Z" fill="#3F1F78"/>
                        <path d="M131 61.8904H130V62.8904H131V61.8904Z" fill="#3F1F78"/>
                        <path d="M132 61.8973H131V62.8973H132V61.8973Z" fill="#3F1F78"/>
                        <path d="M133 61.9041H132V62.9041H133V61.9041Z" fill="#3F1F78"/>
                        <path d="M134 61.911H133V62.911H134V61.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M24 62.1575H23V63.1575H24V62.1575Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M25 62.1644H24V63.1644H25V62.1644Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M26 62.1712H25V63.1712H26V62.1712Z" fill="#3F1F78"/>
                        <path d="M27 62.1781H26V63.1781H27V62.1781Z" fill="#3F1F78"/>
                        <path d="M28 62.1849H27V63.1849H28V62.1849Z" fill="#3F1F78"/>
                        <path d="M29 62.1918H28V63.1918H29V62.1918Z" fill="#3F1F78"/>
                        <path d="M30 62.1986H29V63.1986H30V62.1986Z" fill="#3F1F78"/>
                        <path d="M31 62.2055H30V63.2055H31V62.2055Z" fill="#3F1F78"/>
                        <path d="M32 62.2123H31V63.2123H32V62.2123Z" fill="#3F1F78"/>
                        <path d="M33 62.2192H32V63.2192H33V62.2192Z" fill="#3F1F78"/>
                        <path d="M34 62.226H33V63.226H34V62.226Z" fill="#3F1F78"/>
                        <path d="M35 62.2329H34V63.2329H35V62.2329Z" fill="#3F1F78"/>
                        <path d="M36 62.2397H35V63.2397H36V62.2397Z" fill="#3F1F78"/>
                        <path d="M37 62.2466H36V63.2466H37V62.2466Z" fill="#3F1F78"/>
                        <path d="M38 62.2534H37V63.2534H38V62.2534Z" fill="#3F1F78"/>
                        <path d="M39 62.2603H38V63.2603H39V62.2603Z" fill="#3F1F78"/>
                        <path d="M40 62.2671H39V63.2671H40V62.2671Z" fill="#3F1F78"/>
                        <path d="M41 62.274H40V63.274H41V62.274Z" fill="#3F1F78"/>
                        <path d="M42 62.2808H41V63.2808H42V62.2808Z" fill="#3F1F78"/>
                        <path d="M43 62.2877H42V63.2877H43V62.2877Z" fill="#3F1F78"/>
                        <path d="M44 62.2945H43V63.2945H44V62.2945Z" fill="#3F1F78"/>
                        <path d="M45 62.3014H44V63.3014H45V62.3014Z" fill="#402077" fill-opacity="0.435294"/>
                        <path d="M58 62.3904H57V63.3904H58V62.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 62.3973H58V63.3973H59V62.3973Z" fill="#3F1F78"/>
                        <path d="M60 62.4041H59V63.4041H60V62.4041Z" fill="#3F1F78"/>
                        <path d="M61 62.411H60V63.411H61V62.411Z" fill="#3F1F78"/>
                        <path d="M62 62.4178H61V63.4178H62V62.4178Z" fill="#3F1F78"/>
                        <path d="M63 62.4247H62V63.4247H63V62.4247Z" fill="#3F1F78"/>
                        <path d="M64 62.4315H63V63.4315H64V62.4315Z" fill="#3F1F78"/>
                        <path d="M65 62.4384H64V63.4384H65V62.4384Z" fill="#3F1F78"/>
                        <path d="M66 62.4452H65V63.4452H66V62.4452Z" fill="#3F1F78"/>
                        <path d="M67 62.4521H66V63.4521H67V62.4521Z" fill="#3F1F78"/>
                        <path d="M68 62.4589H67V63.4589H68V62.4589Z" fill="#3F1F78"/>
                        <path d="M69 62.4658H68V63.4658H69V62.4658Z" fill="#3F1F78"/>
                        <path d="M70 62.4726H69V63.4726H70V62.4726Z" fill="#3F1F78"/>
                        <path d="M71 62.4795H70V63.4795H71V62.4795Z" fill="#3F1F78"/>
                        <path d="M72 62.4863H71V63.4863H72V62.4863Z" fill="#3F1F78"/>
                        <path d="M73 62.4931H72V63.4931H73V62.4931Z" fill="#3F1F78"/>
                        <path d="M74 62.5H73V63.5H74V62.5Z" fill="#3F1F78"/>
                        <path d="M75 62.5069H74V63.5069H75V62.5069Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M80 62.5411H79V63.5411H80V62.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 62.5479H80V63.5479H81V62.5479Z" fill="#3F1F78"/>
                        <path d="M82 62.5548H81V63.5548H82V62.5548Z" fill="#3F1F78"/>
                        <path d="M83 62.5616H82V63.5616H83V62.5616Z" fill="#3F1F78"/>
                        <path d="M84 62.5685H83V63.5685H84V62.5685Z" fill="#3F1F78"/>
                        <path d="M85 62.5753H84V63.5753H85V62.5753Z" fill="#3F1F78"/>
                        <path d="M86 62.5822H85V63.5822H86V62.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M88 62.5959H87V63.5959H88V62.5959Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M89 62.6027H88V63.6027H89V62.6027Z" fill="#3F1F78"/>
                        <path d="M90 62.6096H89V63.6096H90V62.6096Z" fill="#3F1F78"/>
                        <path d="M91 62.6164H90V63.6164H91V62.6164Z" fill="#3F1F78"/>
                        <path d="M92 62.6233H91V63.6233H92V62.6233Z" fill="#3F1F78"/>
                        <path d="M93 62.6301H92V63.6301H93V62.6301Z" fill="#3F1F78"/>
                        <path d="M94 62.637H93V63.637H94V62.637Z" fill="#3F1F78"/>
                        <path d="M95 62.6438H94V63.6438H95V62.6438Z" fill="#3F1F78"/>
                        <path d="M96 62.6507H95V63.6507H96V62.6507Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M97 62.6575H96V63.6575H97V62.6575Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M103 62.6986H102V63.6986H103V62.6986Z" fill="#402080" fill-opacity="0.0627451"/>
                        <path d="M104 62.7055H103V63.7055H104V62.7055Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M105 62.7123H104V63.7123H105V62.7123Z" fill="#3F1F78"/>
                        <path d="M106 62.7192H105V63.7192H106V62.7192Z" fill="#3F1F78"/>
                        <path d="M107 62.726H106V63.726H107V62.726Z" fill="#3F1F78"/>
                        <path d="M108 62.7329H107V63.7329H108V62.7329Z" fill="#3F1F78"/>
                        <path d="M109 62.7397H108V63.7397H109V62.7397Z" fill="#3F1F78"/>
                        <path d="M110 62.7466H109V63.7466H110V62.7466Z" fill="#3F1F78"/>
                        <path d="M111 62.7534H110V63.7534H111V62.7534Z" fill="#3F1F78"/>
                        <path d="M112 62.7603H111V63.7603H112V62.7603Z" fill="#3F1F78"/>
                        <path d="M113 62.7671H112V63.7671H113V62.7671Z" fill="#3F1F78"/>
                        <path d="M114 62.774H113V63.774H114V62.774Z" fill="#3F1F78"/>
                        <path d="M115 62.7808H114V63.7808H115V62.7808Z" fill="#3F1F78"/>
                        <path d="M116 62.7877H115V63.7877H116V62.7877Z" fill="#3F1F78"/>
                        <path d="M117 62.7945H116V63.7945H117V62.7945Z" fill="#3F1F78"/>
                        <path d="M118 62.8014H117V63.8014H118V62.8014Z" fill="#3F1F78"/>
                        <path d="M119 62.8082H118V63.8082H119V62.8082Z" fill="#3F1F78"/>
                        <path d="M120 62.8151H119V63.8151H120V62.8151Z" fill="#3F1F78"/>
                        <path d="M121 62.8219H120V63.8219H121V62.8219Z" fill="#3F1F78"/>
                        <path d="M122 62.8288H121V63.8288H122V62.8288Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M123 62.8356H122V63.8356H123V62.8356Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M128 62.8699H127V63.8699H128V62.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 62.8767H128V63.8767H129V62.8767Z" fill="#3F1F78"/>
                        <path d="M130 62.8836H129V63.8836H130V62.8836Z" fill="#3F1F78"/>
                        <path d="M131 62.8904H130V63.8904H131V62.8904Z" fill="#3F1F78"/>
                        <path d="M132 62.8973H131V63.8973H132V62.8973Z" fill="#3F1F78"/>
                        <path d="M133 62.9041H132V63.9041H133V62.9041Z" fill="#3F1F78"/>
                        <path d="M134 62.911H133V63.911H134V62.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M25 63.1644H24V64.1644H25V63.1644Z" fill="#3F2078" fill-opacity="0.74902"/>
                        <path d="M26 63.1712H25V64.1712H26V63.1712Z" fill="#3F1F78"/>
                        <path d="M27 63.1781H26V64.1781H27V63.1781Z" fill="#3F1F78"/>
                        <path d="M28 63.1849H27V64.1849H28V63.1849Z" fill="#3F1F78"/>
                        <path d="M29 63.1918H28V64.1918H29V63.1918Z" fill="#3F1F78"/>
                        <path d="M30 63.1986H29V64.1986H30V63.1986Z" fill="#3F1F78"/>
                        <path d="M31 63.2055H30V64.2055H31V63.2055Z" fill="#3F1F78"/>
                        <path d="M32 63.2123H31V64.2123H32V63.2123Z" fill="#3F1F78"/>
                        <path d="M33 63.2192H32V64.2192H33V63.2192Z" fill="#3F1F78"/>
                        <path d="M34 63.226H33V64.226H34V63.226Z" fill="#3F1F78"/>
                        <path d="M35 63.2329H34V64.2329H35V63.2329Z" fill="#3F1F78"/>
                        <path d="M36 63.2397H35V64.2397H36V63.2397Z" fill="#3F1F78"/>
                        <path d="M37 63.2466H36V64.2466H37V63.2466Z" fill="#3F1F78"/>
                        <path d="M38 63.2534H37V64.2534H38V63.2534Z" fill="#3F1F78"/>
                        <path d="M39 63.2603H38V64.2603H39V63.2603Z" fill="#3F1F78"/>
                        <path d="M40 63.2671H39V64.2671H40V63.2671Z" fill="#3F1F78"/>
                        <path d="M41 63.274H40V64.274H41V63.274Z" fill="#3F1F78"/>
                        <path d="M42 63.2808H41V64.2808H42V63.2808Z" fill="#3F1F78"/>
                        <path d="M43 63.2877H42V64.2877H43V63.2877Z" fill="#3F1F78"/>
                        <path d="M44 63.2945H43V64.2945H44V63.2945Z" fill="#3F1F78"/>
                        <path d="M45 63.3014H44V64.3014H45V63.3014Z" fill="#402075" fill-opacity="0.188235"/>
                        <path d="M58 63.3904H57V64.3904H58V63.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 63.3973H58V64.3973H59V63.3973Z" fill="#3F1F78"/>
                        <path d="M60 63.4041H59V64.4041H60V63.4041Z" fill="#3F1F78"/>
                        <path d="M61 63.411H60V64.411H61V63.411Z" fill="#3F1F78"/>
                        <path d="M62 63.4178H61V64.4178H62V63.4178Z" fill="#3F1F78"/>
                        <path d="M63 63.4247H62V64.4247H63V63.4247Z" fill="#3F1F78"/>
                        <path d="M64 63.4315H63V64.4315H64V63.4315Z" fill="#3F1F78"/>
                        <path d="M65 63.4384H64V64.4384H65V63.4384Z" fill="#3F1F78"/>
                        <path d="M66 63.4452H65V64.4452H66V63.4452Z" fill="#3F1F78"/>
                        <path d="M67 63.4521H66V64.4521H67V63.4521Z" fill="#3F1F78"/>
                        <path d="M68 63.4589H67V64.4589H68V63.4589Z" fill="#3F1F78"/>
                        <path d="M69 63.4658H68V64.4658H69V63.4658Z" fill="#3F1F78"/>
                        <path d="M70 63.4726H69V64.4726H70V63.4726Z" fill="#3F1F78"/>
                        <path d="M71 63.4795H70V64.4795H71V63.4795Z" fill="#3F1F78"/>
                        <path d="M72 63.4863H71V64.4863H72V63.4863Z" fill="#3F1F78"/>
                        <path d="M73 63.4931H72V64.4931H73V63.4931Z" fill="#3F1F78"/>
                        <path d="M74 63.5H73V64.5H74V63.5Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M80 63.5411H79V64.5411H80V63.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 63.5479H80V64.5479H81V63.5479Z" fill="#3F1F78"/>
                        <path d="M82 63.5548H81V64.5548H82V63.5548Z" fill="#3F1F78"/>
                        <path d="M83 63.5616H82V64.5616H83V63.5616Z" fill="#3F1F78"/>
                        <path d="M84 63.5685H83V64.5685H84V63.5685Z" fill="#3F1F78"/>
                        <path d="M85 63.5753H84V64.5753H85V63.5753Z" fill="#3F1F78"/>
                        <path d="M86 63.5822H85V64.5822H86V63.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M89 63.6027H88V64.6027H89V63.6027Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M90 63.6096H89V64.6096H90V63.6096Z" fill="#3F1F78"/>
                        <path d="M91 63.6164H90V64.6164H91V63.6164Z" fill="#3F1F78"/>
                        <path d="M92 63.6233H91V64.6233H92V63.6233Z" fill="#3F1F78"/>
                        <path d="M93 63.6301H92V64.6301H93V63.6301Z" fill="#3F1F78"/>
                        <path d="M94 63.637H93V64.637H94V63.637Z" fill="#3F1F78"/>
                        <path d="M95 63.6438H94V64.6438H95V63.6438Z" fill="#3F1F78"/>
                        <path d="M96 63.6507H95V64.6507H96V63.6507Z" fill="#3F1F78"/>
                        <path d="M97 63.6575H96V64.6575H97V63.6575Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M98 63.6644H97V64.6644H98V63.6644Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M104 63.7055H103V64.7055H104V63.7055Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M105 63.7123H104V64.7123H105V63.7123Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M106 63.7192H105V64.7192H106V63.7192Z" fill="#3F1F78"/>
                        <path d="M107 63.726H106V64.726H107V63.726Z" fill="#3F1F78"/>
                        <path d="M108 63.7329H107V64.7329H108V63.7329Z" fill="#3F1F78"/>
                        <path d="M109 63.7397H108V64.7397H109V63.7397Z" fill="#3F1F78"/>
                        <path d="M110 63.7466H109V64.7466H110V63.7466Z" fill="#3F1F78"/>
                        <path d="M111 63.7534H110V64.7534H111V63.7534Z" fill="#3F1F78"/>
                        <path d="M112 63.7603H111V64.7603H112V63.7603Z" fill="#3F1F78"/>
                        <path d="M113 63.7671H112V64.7671H113V63.7671Z" fill="#3F1F78"/>
                        <path d="M114 63.774H113V64.774H114V63.774Z" fill="#3F1F78"/>
                        <path d="M115 63.7808H114V64.7808H115V63.7808Z" fill="#3F1F78"/>
                        <path d="M116 63.7877H115V64.7877H116V63.7877Z" fill="#3F1F78"/>
                        <path d="M117 63.7945H116V64.7945H117V63.7945Z" fill="#3F1F78"/>
                        <path d="M118 63.8014H117V64.8014H118V63.8014Z" fill="#3F1F78"/>
                        <path d="M119 63.8082H118V64.8082H119V63.8082Z" fill="#3F1F78"/>
                        <path d="M120 63.8151H119V64.8151H120V63.8151Z" fill="#3F1F78"/>
                        <path d="M121 63.8219H120V64.8219H121V63.8219Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M122 63.8288H121V64.8288H122V63.8288Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M128 63.8699H127V64.8699H128V63.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 63.8767H128V64.8767H129V63.8767Z" fill="#3F1F78"/>
                        <path d="M130 63.8836H129V64.8836H130V63.8836Z" fill="#3F1F78"/>
                        <path d="M131 63.8904H130V64.8904H131V63.8904Z" fill="#3F1F78"/>
                        <path d="M132 63.8973H131V64.8973H132V63.8973Z" fill="#3F1F78"/>
                        <path d="M133 63.9041H132V64.9041H133V63.9041Z" fill="#3F1F78"/>
                        <path d="M134 63.911H133V64.911H134V63.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M25 64.1644H24V65.1644H25V64.1644Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M26 64.1712H25V65.1712H26V64.1712Z" fill="#3F1F78"/>
                        <path d="M27 64.1781H26V65.1781H27V64.1781Z" fill="#3F1F78"/>
                        <path d="M28 64.1849H27V65.1849H28V64.1849Z" fill="#3F1F78"/>
                        <path d="M29 64.1918H28V65.1918H29V64.1918Z" fill="#3F1F78"/>
                        <path d="M30 64.1986H29V65.1986H30V64.1986Z" fill="#3F1F78"/>
                        <path d="M31 64.2055H30V65.2055H31V64.2055Z" fill="#3F1F78"/>
                        <path d="M32 64.2123H31V65.2123H32V64.2123Z" fill="#3F1F78"/>
                        <path d="M33 64.2192H32V65.2192H33V64.2192Z" fill="#3F1F78"/>
                        <path d="M34 64.226H33V65.226H34V64.226Z" fill="#3F1F78"/>
                        <path d="M35 64.2329H34V65.2329H35V64.2329Z" fill="#3F1F78"/>
                        <path d="M36 64.2397H35V65.2397H36V64.2397Z" fill="#3F1F78"/>
                        <path d="M37 64.2466H36V65.2466H37V64.2466Z" fill="#3F1F78"/>
                        <path d="M38 64.2534H37V65.2534H38V64.2534Z" fill="#3F1F78"/>
                        <path d="M39 64.2603H38V65.2603H39V64.2603Z" fill="#3F1F78"/>
                        <path d="M40 64.2671H39V65.2671H40V64.2671Z" fill="#3F1F78"/>
                        <path d="M41 64.274H40V65.274H41V64.274Z" fill="#3F1F78"/>
                        <path d="M42 64.2808H41V65.2808H42V64.2808Z" fill="#3F1F78"/>
                        <path d="M43 64.2877H42V65.2877H43V64.2877Z" fill="#3F1F78"/>
                        <path d="M44 64.2945H43V65.2945H44V64.2945Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M58 64.3904H57V65.3904H58V64.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 64.3973H58V65.3973H59V64.3973Z" fill="#3F1F78"/>
                        <path d="M60 64.4041H59V65.4041H60V64.4041Z" fill="#3F1F78"/>
                        <path d="M61 64.411H60V65.411H61V64.411Z" fill="#3F1F78"/>
                        <path d="M62 64.4178H61V65.4178H62V64.4178Z" fill="#3F1F78"/>
                        <path d="M63 64.4247H62V65.4247H63V64.4247Z" fill="#3F1F78"/>
                        <path d="M64 64.4315H63V65.4315H64V64.4315Z" fill="#3F1F78"/>
                        <path d="M65 64.4384H64V65.4384H65V64.4384Z" fill="#3F1F78"/>
                        <path d="M66 64.4452H65V65.4452H66V64.4452Z" fill="#3F1F78"/>
                        <path d="M67 64.4521H66V65.4521H67V64.4521Z" fill="#3F1F78"/>
                        <path d="M68 64.4589H67V65.4589H68V64.4589Z" fill="#3F1F78"/>
                        <path d="M69 64.4658H68V65.4658H69V64.4658Z" fill="#3F1F78"/>
                        <path d="M70 64.4726H69V65.4726H70V64.4726Z" fill="#3F1F78"/>
                        <path d="M71 64.4795H70V65.4795H71V64.4795Z" fill="#3F1F78"/>
                        <path d="M72 64.4863H71V65.4863H72V64.4863Z" fill="#3F1F78"/>
                        <path d="M73 64.4931H72V65.4931H73V64.4931Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M80 64.5411H79V65.5411H80V64.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 64.5479H80V65.5479H81V64.5479Z" fill="#3F1F78"/>
                        <path d="M82 64.5548H81V65.5548H82V64.5548Z" fill="#3F1F78"/>
                        <path d="M83 64.5616H82V65.5616H83V64.5616Z" fill="#3F1F78"/>
                        <path d="M84 64.5685H83V65.5685H84V64.5685Z" fill="#3F1F78"/>
                        <path d="M85 64.5753H84V65.5753H85V64.5753Z" fill="#3F1F78"/>
                        <path d="M86 64.5822H85V65.5822H86V64.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M90 64.6096H89V65.6096H90V64.6096Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M91 64.6164H90V65.6164H91V64.6164Z" fill="#3F1F78"/>
                        <path d="M92 64.6233H91V65.6233H92V64.6233Z" fill="#3F1F78"/>
                        <path d="M93 64.6301H92V65.6301H93V64.6301Z" fill="#3F1F78"/>
                        <path d="M94 64.637H93V65.637H94V64.637Z" fill="#3F1F78"/>
                        <path d="M95 64.6438H94V65.6438H95V64.6438Z" fill="#3F1F78"/>
                        <path d="M96 64.6507H95V65.6507H96V64.6507Z" fill="#3F1F78"/>
                        <path d="M97 64.6575H96V65.6575H97V64.6575Z" fill="#3F1F78"/>
                        <path d="M98 64.6644H97V65.6644H98V64.6644Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M105 64.7123H104V65.7123H105V64.7123Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M106 64.7192H105V65.7192H106V64.7192Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M107 64.726H106V65.726H107V64.726Z" fill="#3F1F78"/>
                        <path d="M108 64.7329H107V65.7329H108V64.7329Z" fill="#3F1F78"/>
                        <path d="M109 64.7397H108V65.7397H109V64.7397Z" fill="#3F1F78"/>
                        <path d="M110 64.7466H109V65.7466H110V64.7466Z" fill="#3F1F78"/>
                        <path d="M111 64.7534H110V65.7534H111V64.7534Z" fill="#3F1F78"/>
                        <path d="M112 64.7603H111V65.7603H112V64.7603Z" fill="#3F1F78"/>
                        <path d="M113 64.7671H112V65.7671H113V64.7671Z" fill="#3F1F78"/>
                        <path d="M114 64.774H113V65.774H114V64.774Z" fill="#3F1F78"/>
                        <path d="M115 64.7808H114V65.7808H115V64.7808Z" fill="#3F1F78"/>
                        <path d="M116 64.7877H115V65.7877H116V64.7877Z" fill="#3F1F78"/>
                        <path d="M117 64.7945H116V65.7945H117V64.7945Z" fill="#3F1F78"/>
                        <path d="M118 64.8014H117V65.8014H118V64.8014Z" fill="#3F1F78"/>
                        <path d="M119 64.8082H118V65.8082H119V64.8082Z" fill="#3F1F78"/>
                        <path d="M120 64.8151H119V65.8151H120V64.8151Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M121 64.8219H120V65.8219H121V64.8219Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M128 64.8699H127V65.8699H128V64.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 64.8767H128V65.8767H129V64.8767Z" fill="#3F1F78"/>
                        <path d="M130 64.8836H129V65.8836H130V64.8836Z" fill="#3F1F78"/>
                        <path d="M131 64.8904H130V65.8904H131V64.8904Z" fill="#3F1F78"/>
                        <path d="M132 64.8973H131V65.8973H132V64.8973Z" fill="#3F1F78"/>
                        <path d="M133 64.9041H132V65.9041H133V64.9041Z" fill="#3F1F78"/>
                        <path d="M134 64.911H133V65.911H134V64.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M25 65.1644H24V66.1644H25V65.1644Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M26 65.1712H25V66.1712H26V65.1712Z" fill="#3F1F78"/>
                        <path d="M27 65.1781H26V66.1781H27V65.1781Z" fill="#3F1F78"/>
                        <path d="M28 65.1849H27V66.1849H28V65.1849Z" fill="#3F1F78"/>
                        <path d="M29 65.1918H28V66.1918H29V65.1918Z" fill="#3F1F78"/>
                        <path d="M30 65.1986H29V66.1986H30V65.1986Z" fill="#3F1F78"/>
                        <path d="M31 65.2055H30V66.2055H31V65.2055Z" fill="#3F1F78"/>
                        <path d="M32 65.2123H31V66.2123H32V65.2123Z" fill="#3F1F78"/>
                        <path d="M33 65.2192H32V66.2192H33V65.2192Z" fill="#3F1F78"/>
                        <path d="M34 65.226H33V66.226H34V65.226Z" fill="#3F1F78"/>
                        <path d="M35 65.2329H34V66.2329H35V65.2329Z" fill="#3F1F78"/>
                        <path d="M36 65.2397H35V66.2397H36V65.2397Z" fill="#3F1F78"/>
                        <path d="M37 65.2466H36V66.2466H37V65.2466Z" fill="#3F1F78"/>
                        <path d="M38 65.2534H37V66.2534H38V65.2534Z" fill="#3F1F78"/>
                        <path d="M39 65.2603H38V66.2603H39V65.2603Z" fill="#3F1F78"/>
                        <path d="M40 65.2671H39V66.2671H40V65.2671Z" fill="#3F1F78"/>
                        <path d="M41 65.274H40V66.274H41V65.274Z" fill="#3F1F78"/>
                        <path d="M42 65.2808H41V66.2808H42V65.2808Z" fill="#3F1F78"/>
                        <path d="M43 65.2877H42V66.2877H43V65.2877Z" fill="#3F1F78"/>
                        <path d="M44 65.2945H43V66.2945H44V65.2945Z" fill="#3F1E78" fill-opacity="0.623529"/>
                        <path d="M58 65.3904H57V66.3904H58V65.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 65.3973H58V66.3973H59V65.3973Z" fill="#3F1F78"/>
                        <path d="M60 65.4041H59V66.4041H60V65.4041Z" fill="#3F1F78"/>
                        <path d="M61 65.411H60V66.411H61V65.411Z" fill="#3F1F78"/>
                        <path d="M62 65.4178H61V66.4178H62V65.4178Z" fill="#3F1F78"/>
                        <path d="M63 65.4247H62V66.4247H63V65.4247Z" fill="#3F1F78"/>
                        <path d="M64 65.4315H63V66.4315H64V65.4315Z" fill="#3F1F78"/>
                        <path d="M65 65.4384H64V66.4384H65V65.4384Z" fill="#3F1F78"/>
                        <path d="M66 65.4452H65V66.4452H66V65.4452Z" fill="#3F1F78"/>
                        <path d="M67 65.4521H66V66.4521H67V65.4521Z" fill="#3F1F78"/>
                        <path d="M68 65.4589H67V66.4589H68V65.4589Z" fill="#3F1F78"/>
                        <path d="M69 65.4658H68V66.4658H69V65.4658Z" fill="#3F1F78"/>
                        <path d="M70 65.4726H69V66.4726H70V65.4726Z" fill="#3F1F78"/>
                        <path d="M71 65.4795H70V66.4795H71V65.4795Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M72 65.4863H71V66.4863H72V65.4863Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M80 65.5411H79V66.5411H80V65.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 65.5479H80V66.5479H81V65.5479Z" fill="#3F1F78"/>
                        <path d="M82 65.5548H81V66.5548H82V65.5548Z" fill="#3F1F78"/>
                        <path d="M83 65.5616H82V66.5616H83V65.5616Z" fill="#3F1F78"/>
                        <path d="M84 65.5685H83V66.5685H84V65.5685Z" fill="#3F1F78"/>
                        <path d="M85 65.5753H84V66.5753H85V65.5753Z" fill="#3F1F78"/>
                        <path d="M86 65.5822H85V66.5822H86V65.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M91 65.6164H90V66.6164H91V65.6164Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M92 65.6233H91V66.6233H92V65.6233Z" fill="#3F1F78"/>
                        <path d="M93 65.6301H92V66.6301H93V65.6301Z" fill="#3F1F78"/>
                        <path d="M94 65.637H93V66.637H94V65.637Z" fill="#3F1F78"/>
                        <path d="M95 65.6438H94V66.6438H95V65.6438Z" fill="#3F1F78"/>
                        <path d="M96 65.6507H95V66.6507H96V65.6507Z" fill="#3F1F78"/>
                        <path d="M97 65.6575H96V66.6575H97V65.6575Z" fill="#3F1F78"/>
                        <path d="M98 65.6644H97V66.6644H98V65.6644Z" fill="#3F1F78"/>
                        <path d="M107 65.726H106V66.726H107V65.726Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M108 65.7329H107V66.7329H108V65.7329Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M109 65.7397H108V66.7397H109V65.7397Z" fill="#3F1F78"/>
                        <path d="M110 65.7466H109V66.7466H110V65.7466Z" fill="#3F1F78"/>
                        <path d="M111 65.7534H110V66.7534H111V65.7534Z" fill="#3F1F78"/>
                        <path d="M112 65.7603H111V66.7603H112V65.7603Z" fill="#3F1F78"/>
                        <path d="M113 65.7671H112V66.7671H113V65.7671Z" fill="#3F1F78"/>
                        <path d="M114 65.774H113V66.774H114V65.774Z" fill="#3F1F78"/>
                        <path d="M115 65.7808H114V66.7808H115V65.7808Z" fill="#3F1F78"/>
                        <path d="M116 65.7877H115V66.7877H116V65.7877Z" fill="#3F1F78"/>
                        <path d="M117 65.7945H116V66.7945H117V65.7945Z" fill="#3F1F78"/>
                        <path d="M118 65.8014H117V66.8014H118V65.8014Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M119 65.8082H118V66.8082H119V65.8082Z" fill="#3E1E78" fill-opacity="0.498039"/>
                        <path d="M120 65.8151H119V66.8151H120V65.8151Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M128 65.8699H127V66.8699H128V65.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 65.8767H128V66.8767H129V65.8767Z" fill="#3F1F78"/>
                        <path d="M130 65.8836H129V66.8836H130V65.8836Z" fill="#3F1F78"/>
                        <path d="M131 65.8904H130V66.8904H131V65.8904Z" fill="#3F1F78"/>
                        <path d="M132 65.8973H131V66.8973H132V65.8973Z" fill="#3F1F78"/>
                        <path d="M133 65.9041H132V66.9041H133V65.9041Z" fill="#3F1F78"/>
                        <path d="M134 65.911H133V66.911H134V65.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M26 66.1712H25V67.1712H26V66.1712Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M27 66.1781H26V67.1781H27V66.1781Z" fill="#3F1F78"/>
                        <path d="M28 66.1849H27V67.1849H28V66.1849Z" fill="#3F1F78"/>
                        <path d="M29 66.1918H28V67.1918H29V66.1918Z" fill="#3F1F78"/>
                        <path d="M30 66.1986H29V67.1986H30V66.1986Z" fill="#3F1F78"/>
                        <path d="M31 66.2055H30V67.2055H31V66.2055Z" fill="#3F1F78"/>
                        <path d="M32 66.2123H31V67.2123H32V66.2123Z" fill="#3F1F78"/>
                        <path d="M33 66.2192H32V67.2192H33V66.2192Z" fill="#3F1F78"/>
                        <path d="M34 66.226H33V67.226H34V66.226Z" fill="#3F1F78"/>
                        <path d="M35 66.2329H34V67.2329H35V66.2329Z" fill="#3F1F78"/>
                        <path d="M36 66.2397H35V67.2397H36V66.2397Z" fill="#3F1F78"/>
                        <path d="M37 66.2466H36V67.2466H37V66.2466Z" fill="#3F1F78"/>
                        <path d="M38 66.2534H37V67.2534H38V66.2534Z" fill="#3F1F78"/>
                        <path d="M39 66.2603H38V67.2603H39V66.2603Z" fill="#3F1F78"/>
                        <path d="M40 66.2671H39V67.2671H40V66.2671Z" fill="#3F1F78"/>
                        <path d="M41 66.274H40V67.274H41V66.274Z" fill="#3F1F78"/>
                        <path d="M42 66.2808H41V67.2808H42V66.2808Z" fill="#3F1F78"/>
                        <path d="M43 66.2877H42V67.2877H43V66.2877Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M44 66.2945H43V67.2945H44V66.2945Z" fill="#402078" fill-opacity="0.12549"/>
                        <path d="M58 66.3904H57V67.3904H58V66.3904Z" fill="#402078" fill-opacity="0.623529"/>
                        <path d="M59 66.3973H58V67.3973H59V66.3973Z" fill="#3F1F78"/>
                        <path d="M60 66.4041H59V67.4041H60V66.4041Z" fill="#3F1F78"/>
                        <path d="M61 66.411H60V67.411H61V66.411Z" fill="#3F1F78"/>
                        <path d="M62 66.4178H61V67.4178H62V66.4178Z" fill="#3F1F78"/>
                        <path d="M63 66.4247H62V67.4247H63V66.4247Z" fill="#3F1F78"/>
                        <path d="M64 66.4315H63V67.4315H64V66.4315Z" fill="#3F1F78"/>
                        <path d="M65 66.4384H64V67.4384H65V66.4384Z" fill="#3F1F78"/>
                        <path d="M66 66.4452H65V67.4452H66V66.4452Z" fill="#3F1F78"/>
                        <path d="M67 66.4521H66V67.4521H67V66.4521Z" fill="#3F1F78"/>
                        <path d="M68 66.4589H67V67.4589H68V66.4589Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M69 66.4658H68V67.4658H69V66.4658Z" fill="#401E77" fill-opacity="0.560784"/>
                        <path d="M70 66.4726H69V67.4726H70V66.4726Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M80 66.5411H79V67.5411H80V66.5411Z" fill="#402078" fill-opacity="0.25098"/>
                        <path d="M81 66.5479H80V67.5479H81V66.5479Z" fill="#3F1F78"/>
                        <path d="M82 66.5548H81V67.5548H82V66.5548Z" fill="#3F1F78"/>
                        <path d="M83 66.5616H82V67.5616H83V66.5616Z" fill="#3F1F78"/>
                        <path d="M84 66.5685H83V67.5685H84V66.5685Z" fill="#3F1F78"/>
                        <path d="M85 66.5753H84V67.5753H85V66.5753Z" fill="#3F1F78"/>
                        <path d="M86 66.5822H85V67.5822H86V66.5822Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M92 66.6233H91V67.6233H92V66.6233Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M93 66.6301H92V67.6301H93V66.6301Z" fill="#3F1F78"/>
                        <path d="M94 66.637H93V67.637H94V66.637Z" fill="#3F1F78"/>
                        <path d="M95 66.6438H94V67.6438H95V66.6438Z" fill="#3F1F78"/>
                        <path d="M96 66.6507H95V67.6507H96V66.6507Z" fill="#3F1F78"/>
                        <path d="M97 66.6575H96V67.6575H97V66.6575Z" fill="#3F1F78"/>
                        <path d="M98 66.6644H97V67.6644H98V66.6644Z" fill="#3F1F78"/>
                        <path d="M108 66.7329H107V67.7329H108V66.7329Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M109 66.7397H108V67.7397H109V66.7397Z" fill="#402078" fill-opacity="0.376471"/>
                        <path d="M110 66.7466H109V67.7466H110V66.7466Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M111 66.7534H110V67.7534H111V66.7534Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M112 66.7603H111V67.7603H112V66.7603Z" fill="#3F1F78"/>
                        <path d="M113 66.7671H112V67.7671H113V66.7671Z" fill="#3F1F78"/>
                        <path d="M114 66.774H113V67.774H114V66.774Z" fill="#3F1F78"/>
                        <path d="M115 66.7808H114V67.7808H115V66.7808Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M116 66.7877H115V67.7877H116V66.7877Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M117 66.7945H116V67.7945H117V66.7945Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M118 66.8014H117V67.8014H118V66.8014Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M128 66.8699H127V67.8699H128V66.8699Z" fill="#402078" fill-opacity="0.74902"/>
                        <path d="M129 66.8767H128V67.8767H129V66.8767Z" fill="#3F1F78"/>
                        <path d="M130 66.8836H129V67.8836H130V66.8836Z" fill="#3F1F78"/>
                        <path d="M131 66.8904H130V67.8904H131V66.8904Z" fill="#3F1F78"/>
                        <path d="M132 66.8973H131V67.8973H132V66.8973Z" fill="#3F1F78"/>
                        <path d="M133 66.9041H132V67.9041H133V66.9041Z" fill="#3F1F78"/>
                        <path d="M134 66.911H133V67.911H134V66.911Z" fill="#402079" fill-opacity="0.372549"/>
                        <path d="M27 67.1781H26V68.1781H27V67.1781Z" fill="#3E2078" fill-opacity="0.498039"/>
                        <path d="M28 67.1849H27V68.1849H28V67.1849Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M29 67.1918H28V68.1918H29V67.1918Z" fill="#3F1F78"/>
                        <path d="M30 67.1986H29V68.1986H30V67.1986Z" fill="#3F1F78"/>
                        <path d="M31 67.2055H30V68.2055H31V67.2055Z" fill="#3F1F78"/>
                        <path d="M32 67.2123H31V68.2123H32V67.2123Z" fill="#3F1F78"/>
                        <path d="M33 67.2192H32V68.2192H33V67.2192Z" fill="#3F1F78"/>
                        <path d="M34 67.226H33V68.226H34V67.226Z" fill="#3F1F78"/>
                        <path d="M35 67.2329H34V68.2329H35V67.2329Z" fill="#3F1F78"/>
                        <path d="M36 67.2397H35V68.2397H36V67.2397Z" fill="#3F1F78"/>
                        <path d="M37 67.2466H36V68.2466H37V67.2466Z" fill="#3F1F78"/>
                        <path d="M38 67.2534H37V68.2534H38V67.2534Z" fill="#3F1F78"/>
                        <path d="M39 67.2603H38V68.2603H39V67.2603Z" fill="#3F1F78"/>
                        <path d="M40 67.2671H39V68.2671H40V67.2671Z" fill="#3F1F78"/>
                        <path d="M41 67.274H40V68.274H41V67.274Z" fill="#3F1F78"/>
                        <path d="M42 67.2808H41V68.2808H42V67.2808Z" fill="#3F1F78" fill-opacity="0.74902"/>
                        <path d="M43 67.2877H42V68.2877H43V67.2877Z" fill="#40207A" fill-opacity="0.188235"/>
                        <path d="M58 67.3904H57V68.3904H58V67.3904Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M59 67.3973H58V68.3973H59V67.3973Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M60 67.4041H59V68.4041H60V67.4041Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M61 67.411H60V68.411H61V67.411Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M62 67.4178H61V68.4178H62V67.4178Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M63 67.4247H62V68.4247H63V67.4247Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M64 67.4315H63V68.4315H64V67.4315Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M65 67.4384H64V68.4384H65V67.4384Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M66 67.4452H65V68.4452H66V67.4452Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M113 67.7671H112V68.7671H113V67.7671Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M128 67.8699H127V68.8699H128V67.8699Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M129 67.8767H128V68.8767H129V67.8767Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M130 67.8836H129V68.8836H130V67.8836Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M131 67.8904H130V68.8904H131V67.8904Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M132 67.8973H131V68.8973H132V67.8973Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M133 67.9041H132V68.9041H133V67.9041Z" fill="#42217B" fill-opacity="0.121569"/>
                        <path d="M134 67.911H133V68.911H134V67.911Z" fill="#402070" fill-opacity="0.0627451"/>
                        <path d="M29 68.1918H28V69.1918H29V68.1918Z" fill="#412079" fill-opacity="0.247059"/>
                        <path d="M30 68.1986H29V69.1986H30V68.1986Z" fill="#402078" fill-opacity="0.498039"/>
                        <path d="M31 68.2055H30V69.2055H31V68.2055Z" fill="#3F2079" fill-opacity="0.686275"/>
                        <path d="M32 68.2123H31V69.2123H32V68.2123Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M33 68.2192H32V69.2192H33V68.2192Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M34 68.226H33V69.226H34V68.226Z" fill="#3F1F78"/>
                        <path d="M35 68.2329H34V69.2329H35V68.2329Z" fill="#3F1F78"/>
                        <path d="M36 68.2397H35V69.2397H36V68.2397Z" fill="#3F1F79" fill-opacity="0.937255"/>
                        <path d="M37 68.2466H36V69.2466H37V68.2466Z" fill="#3F1F78" fill-opacity="0.87451"/>
                        <path d="M38 68.2534H37V69.2534H38V68.2534Z" fill="#3F1F79" fill-opacity="0.811765"/>
                        <path d="M39 68.2603H38V69.2603H39V68.2603Z" fill="#3F2078" fill-opacity="0.623529"/>
                        <path d="M40 68.2671H39V69.2671H40V68.2671Z" fill="#40207A" fill-opacity="0.435294"/>
                        <path d="M41 68.274H40V69.274H41V68.274Z" fill="#402070" fill-opacity="0.0627451"/>
                    </g>
                </g>
                <defs>
                    <clipPath id="clip0_1_5">
                        <rect width="146" height="69" fill="white"/>
                    </clipPath>
                    <clipPath id="clip1_1_5">
                        <rect width="146" height="69" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
    </div>
</div>
</body>
</html>
