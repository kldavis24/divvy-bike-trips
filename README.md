<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Laravel Divvy E-Bike Trips Project

Divvy is an e-bike company in Chicago, and they make their bike rental trip info available for public download. This data includes information such as which station the bike was rented from, the trip length, which station the bike was returned to, etc. I decided to make a fun project within Laravel to determine the following:

 - Top 10 most arrived at stations
 - Top 10 most departed stations
 - Top 10 stations where a bike was rented, and returned to another station
 - The two stations which have the most rentals and returns between each other (with count)

The included .zip file within the `/database/seeders/csv` directory is Q3 data from 2019, and will seed ~1.6 million records into the `trips` table once unpacked. If you'd like to download other data please visit the [Divvy trips s3 bucket download page](https://divvy-tripdata.s3.amazonaws.com/index.html). Just note that the headers for CSV you download **MUST** match what is included within the .zip file for the database seeders to function out of the box.

You may host this locally with artisan and MySQL, but it was developed with [Laravel Sail](https://laravel.com/docs/11.x/sail) using Docker. If you'd like to host it with the included container tools, just be sure you can use Sail and Docker tools (compose, desktop, etc.) locally.

### Hosting Locally With Sail

I recommend adding the following to your `.zshrc` file to be able to simply use `sail` in your terminal: `alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'`

- `sail up`
- `sail npm install`
    - You may need to include the `--force` flag
- `sail npm run dev`
- Once `npm` is running, the Laravel welcome page should be visible. Simply register and you'll gain access to the dashboard!
