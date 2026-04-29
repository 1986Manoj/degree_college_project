<table width="100%" style="margin: 0 auto;">
    <tr>
        <td style="text-align: center; vertical-align: middle; width: 100px; border: none;">
            <img src="{{ asset(getSchoolLogo($client)) }}"
                style="height: 100px; width: 100px; border-radius: 15px;">
        </td>
    </tr>
    <tr>
        <td style="text-align: center; vertical-align: middle; padding-left: 20px; border: none;">
            <div class="schoolname">
                <h1 style="margin: 0;">{{ getSchoolName($client) }}</h1>
            </div>
            <div class="schooladdress">
                <h3 style="margin: 0;">{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}
                </h3>
            </div>
        </td>
    </tr>
</table>
