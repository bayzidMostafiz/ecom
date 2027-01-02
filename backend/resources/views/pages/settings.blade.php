@extends('layouts.admin')

@section('title', 'General Settings')
@section('header', 'System Settings')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="max-w-6xl mx-auto">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Settings</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        
                                                <!-- Settings Sidebar (Internal) -->
                        <div class="md:col-span-3 space-y-1">
                            <a href="/settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium transition-colors border-l-4 border-blue-600 dark:border-blue-500"><i class="fa-solid fa-sliders w-5 mr-2"></i> General</a>
                            <a href="/store-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-store w-5 mr-2"></i> Store</a>
                            <a href="/currency-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-coins w-5 mr-2"></i> Currency</a>
                            <a href="/tax-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-percent w-5 mr-2"></i> Tax</a>
                            <a href="/language-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-language w-5 mr-2"></i> Language</a>
                            <a href="/email-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                            <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                            <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                            <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
                        </div>
                        <!-- Settings Content -->
                        <div class="md:col-span-9">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8 transition-colors duration-300">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">General Information</h3>
                                
                                <form onsubmit="event.preventDefault(); if(window.showToast) showToast('General settings saved successfully.');">
                                    <div class="space-y-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Store Name</label>
                                            <input type="text" value="eBazaar Online Store" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none transition-colors">
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Email</label>
                                                <input type="email" value="support@ebazaar.com" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Phone</label>
                                                <input type="tel" value="+880 1712-345678" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none transition-colors">
                                            </div>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Default Currency</label>
                                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none transition-colors">
                                                    <option value="USD" selected>USD ($)</option>
                                                    <option value="BDT">BDT (৳)</option>
                                                    <option value="EUR">EUR (€)</option>
                                                    <option value="GBP">GBP (£)</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Timezone</label>
                                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none transition-colors">
                                                    <option value="UTC">UTC (Coordinated Universal Time)</option>
                                                    <option value="Asia/Dhaka" selected>Asia/Dhaka (UTC+6)</option>
                                                    <option value="EST">America/New_York (EST)</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Store Physical Address</label>
                                            <textarea rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none transition-colors">123 E-commerce Street, Tech Valley, Dhaka 1200</textarea>
                                        </div>
                                        
                                        <!-- Toggle Switches -->
                                        <div class="space-y-4 pt-6 border-t border-gray-100 dark:border-gray-700">
                                            <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-4">System Preferences</h4>
                                            
                                            <label class="inline-flex items-center cursor-pointer">
                                                <input type="checkbox" value="" class="sr-only peer" checked>
                                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                                <span class="ms-3 text-sm font-medium text-gray-700 dark:text-gray-300">Enable Customer Registration</span>
                                            </label>
                                            <br>
                                            <label class="inline-flex items-center cursor-pointer mt-2">
                                                <input type="checkbox" value="" class="sr-only peer">
                                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                                <span class="ms-3 text-sm font-medium text-gray-700 dark:text-gray-300">Maintenance Mode</span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Actions -->
                                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-4">
                                        <button type="submit" class="px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 transition-colors font-medium">Save Settings</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
