@extends('applicant.layout')

@section('content')

<div class="applications-header">
    <h2 class="page-title">My Applications</h2>
    <p class="page-subtitle">View all your submitted job applications and track their progress.</p>
</div>

<div class="applications-container">

    <table class="applications-table">
        <thead>
            <tr>
                <th>Position</th>
                <th>Department</th>
                <th>Date Applied</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            {{-- Example Row 1 --}}
            <tr>
                <td>Software Engineer</td>
                <td>IT Department</td>
                <td>12 Feb 2025</td>
                <td><span class="badge submitted">Submitted</span></td>
                <td>
                    <a href="#" class="btn-view">View</a>
                </td>
            </tr>

            {{-- Example Row 2 --}}
            <tr>
                <td>HR Executive</td>
                <td>Human Resource</td>
                <td>28 Jan 2025</td>
                <td><span class="badge reviewing">Under Review</span></td>
                <td>
                    <a href="#" class="btn-view">View</a>
                </td>
            </tr>

            {{-- Example Row 3 --}}
            <tr>
                <td>Marketing Assistant</td>
                <td>Marketing</td>
                <td>10 Jan 2025</td>
                <td><span class="badge rejected">Rejected</span></td>
                <td>
                    <a href="#" class="btn-view">View</a>
                </td>
            </tr>

        </tbody>

    </table>

</div>

@endsection
