@extends('layouts.app')
@section('title', "Dashbord | User")
@section('Main-Content')
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th
                                            class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                           User ID</th>
                                        <th
                                            class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                           UserName</th>
                                        <th
                                            class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            Email</th>
                                        <th
                                            class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            Image</th>

                                        <th
                                            class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div
                                                    class="h-10 w-10 shrink-0 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">emp001
                                          </div>

                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">Soun Saravuth</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">sounsaravuth3@gmail.com</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                            <img src="{{ asset('image/vuth.jpg') }}" alt="User Image"
                                                class="h-10 w-10 rounded-full object-cover">
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            <button class="text-slate-600 hover:text-slate-900 mr-3"><i
                                                    class="fas fa-edit"></i></button>
                                            <button class="text-red-500 hover:text-red-700"><i
                                                    class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div
                                                    class="h-10 w-10 shrink-0 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">emp002
                                                    </div>

                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">S</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">CON-042</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">$2.50</td>

                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            <button class="text-slate-600 hover:text-slate-900 mr-3"><i
                                                    class="fas fa-edit"></i></button>
                                            <button class="text-red-500 hover:text-red-700"><i
                                                    class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
@endsection
