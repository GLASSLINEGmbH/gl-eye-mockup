<?php

namespace App\Http\Controllers;

class ToastTestController extends Controller
{
    /**
     * Display the toast testing page
     */
    public function index()
    {
        return inertia('ToastTest');
    }

    /**
     * Test success toast
     */
    public function testSuccess()
    {
        return redirect()->route('toast.test')
            ->with('success', 'Success! This is a success toast message.');
    }

    /**
     * Test error toast
     */
    public function testError()
    {
        return redirect()->route('toast.test')
            ->with('error', 'Error! Something went wrong.');
    }

    /**
     * Test warning toast
     */
    public function testWarning()
    {
        return redirect()->route('toast.test')
            ->with('warning', 'Warning! Please review this information.');
    }

    /**
     * Test info toast
     */
    public function testInfo()
    {
        return redirect()->route('toast.test')
            ->with('info', 'Info: New features are available.');
    }

    /**
     * Test multiple toasts
     */
    public function testMultiple()
    {
        return redirect()->route('toast.test')
            ->with('success', 'Operation completed successfully!')
            ->with('info', 'Check your email for confirmation.');
    }
}
