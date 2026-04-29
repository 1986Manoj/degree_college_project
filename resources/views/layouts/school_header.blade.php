<table width="100%" style="margin: 0 auto;">
    <tr>
        <td style="text-align: center; vertical-align: middle; width: 80px; border: none;">
                 <img src="{{  asset(getSchoolLogo($client)) }}"
                                style="height: 80px; width: 80px; border-radius: 15px;">
        </td>
    </tr>
    <tr>
        <td style="text-align: center; vertical-align: middle; padding-left: 20px; border: none;">
            <div class="schoolname">
                <h4 style="margin: 0;">{{ getSchoolName($client) }}</h4>
            </div>
            <div class="schooladdress">
                <h6 style="margin: 0;">{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}
                </h6>
            </div>
        </td>
    </tr>
</table>
