<table>
  <tr>
    <td style="font-weight: bold; text-align: end; vertical-align: top; padding-top: 5px;">Küldő</td>
    <td style="padding-left: 10px; vertical-align: top; padding-top: 5px;">{{$sender}}</td>
  </tr>
  <tr>
    <td style="font-weight: bold; text-align: end; padding-top: 20px; vertical-align: top;">E-mail cím</td>
    <td style="padding-top: 20px; padding-left: 10px; vertical-align: top;">{{$email}}</td>
  </tr>
  <tr>
    <td style="font-weight: bold; text-align: end; vertical-align: top; padding-top: 5px;">Kapcsolat</td>
    <td style="padding-left: 10px; vertical-align: top; padding-top: 5px;">{{$contact}}</td>
  </tr>
  <tr>
    <td style="font-weight: bold; text-align: end; vertical-align: top; padding-top: 5px;">Küldés ideje</td>
    <td style="padding-left: 10px; vertical-align: top; padding-top: 5px;">{{$created_at}}</td>
  </tr>
  <tr>
    <td style="font-weight: bold; text-align: end; vertical-align: top; padding-top: 5px;">Üzenet</td>
    <td style="padding-left: 10px; vertical-align: top; padding-top: 5px;">{{$ownMessage}}</td>
  </tr>
  <tr>
    <td style="font-weight: bold; text-align: end; vertical-align: top; padding-top: 5px;">Kategória</td>
    <td style="padding-left: 10px; vertical-align: top; padding-top: 5px;">{{ __('Category_' . $category_name) }}</td>
  </tr>
</table>