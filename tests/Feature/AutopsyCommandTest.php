<?php

it('runs autopsy command successfully', function () {
    $this->artisan('autopsy:run')->assertExitCode(0);
});

it('runs security module', function () {
    $this->artisan('autopsy:run --module=security')->assertExitCode(0);
});

it('runs quality module', function () {
    $this->artisan('autopsy:run --module=quality')->assertExitCode(0);
});

it('runs architecture module', function () {
    $this->artisan('autopsy:run --module=architecture')->assertExitCode(0);
});

it('runs performance module', function () {
    $this->artisan('autopsy:run --module=performance')->assertExitCode(0);
});
