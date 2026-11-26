@extends('admin.layouts.admin')
@section('title','MLM Software - Admin Panel')
@section('content')
    <div class="row">
        <div class="col-md-12 mb-3">
            <h4 class="card-title">Admin Charges</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="card-title">Charges & MLM Plan Configuration</h4>
                                {!! Form::model($details, ['files' => true]) !!}
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('activation_amount','User Activation Amount ($)') !!}
                                            {!! Form::number('activation_amount', $details->activation_amount ?? 50.00, ['class'=>'form-control', 'step'=>'0.01', 'placeholder'=>'Enter activation amount (default 50)']) !!}
                                            <small class="text-muted">Amount required from connected wallet to activate account.</small>
                                            @error('activation_amount')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('daily_roi_amount','Daily Trade Profit Amount ($)') !!}
                                            {!! Form::number('daily_roi_amount', $details->daily_roi_amount ?? 1.00, ['class'=>'form-control', 'step'=>'0.01', 'placeholder'=>'Enter daily trade earning (default 1)']) !!}
                                            <small class="text-muted">Amount earned per daily trade execution.</small>
                                            @error('daily_roi_amount')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('company_bep20_address','Company BEP-20 Wallet Address') !!}
                                            {!! Form::text('company_bep20_address', null, ['class'=>'form-control', 'placeholder'=>'0x... company deposit address']) !!}
                                            <small class="text-muted">USDT (BEP-20) address where users send activation funds.</small>
                                            @error('company_bep20_address')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('company_qr_image','Company Wallet QR Code (Optional)') !!}
                                            {!! Form::file('company_qr_image', ['class'=>'form-control', 'accept'=>'image/*']) !!}
                                            @if(!empty($details->company_qr_image))
                                                <div class="mt-2">
                                                    <img src="{{ asset('images/' . $details->company_qr_image) }}" alt="QR Code" style="height: 60px; border-radius: 6px; border: 1px solid #ddd;">
                                                    <small class="d-block text-muted">Current QR Code</small>
                                                </div>
                                            @endif
                                            @error('company_qr_image')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('direct_income_left','Direct Left Referral Income ($)') !!}
                                            {!! Form::number('direct_income_left', null, ['class'=>'form-control', 'step'=>'0.01', 'placeholder'=>'Income for direct on Left leg']) !!}
                                            <small class="text-muted">Commission awarded to sponsor when direct is placed on Left leg.</small>
                                            @error('direct_income_left')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('direct_income_right','Direct Right Referral Income ($)') !!}
                                            {!! Form::number('direct_income_right', null, ['class'=>'form-control', 'step'=>'0.01', 'placeholder'=>'Income for direct on Right leg']) !!}
                                            <small class="text-muted">Commission awarded to sponsor when direct is placed on Right leg.</small>
                                            @error('direct_income_right')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('pair_amount','Pair Match Income ($)') !!}
                                            {!! Form::number('pair_amount', null, ['class'=>'form-control', 'step'=>'0.01', 'placeholder'=>'Income per 1:1 pair match']) !!}
                                            <small class="text-muted">Commission per 1:1 Left:Right matched pair.</small>
                                            @error('pair_amount')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('capping_of_pair','Daily Pair Capping (0 for Unlimited)') !!}
                                            {!! Form::number('capping_of_pair', null, ['class'=>'form-control', 'placeholder'=>'Enter max pairs per day or 0 for unlimited']) !!}
                                            <small class="text-muted">Set 0 for unlimited pairs; otherwise limits daily matched pairs.</small>
                                            @error('capping_of_pair')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('tds_charges','TDS Charges (%)') !!}
                                            {!! Form::number('tds_charges', null, ['class'=>'form-control', 'placeholder'=>'Enter TDS charges']) !!}
                                            @error('tds_charges')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('admin_charges','Admin Charges (%)') !!}
                                            {!! Form::number('admin_charges', null, ['class'=>'form-control', 'placeholder'=>'Enter admin charges']) !!}
                                            @error('admin_charges')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            {!! Form::label('id_prefix','ID Prefix') !!}
                                            {!! Form::text('id_prefix', null, ['class'=>'form-control', 'placeholder'=>'Enter id prefix text (e.g. DB)']) !!}
                                            @error('id_prefix')
                                                <span class="help-block text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mt-3">
                                            {!! Form::submit('Save Charges & Plan Settings', ['class'=>'btn btn-main']) !!}
                                        </div>
                                    </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @parent
    <script>
        $(document).ready(function(){

        });
    </script>
@endsection
