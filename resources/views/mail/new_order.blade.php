<x-mail::message>
<h1 style="text-align: center; font-size: 24px">
  Congratulations! You have a new order.
</h1>

<x-mail::button :url="$order->id">
  View order details
</x-mail::button>

<h3 style="font-size: 20px; margin-bottom: 15px">Order summary</h3>

<x-mail::table>
  <table>
    <tbody>
      <tr>
        <td>Order #</td>
        <td>{{ $order->id }}</td>
      </tr>
      <tr>
        <td>Order Date</td>
        <td>{{ $order->created_at }}</td>
      </tr>
      <tr>
        <td>Order Total</td>
        <td>{{ \Illuminate\Support\Number::currency($order->total_price) }}</td>
      </tr>
    </tbody>
  </table>
</x-mail::table>

<hr>

<x-mail::table>
  <table>
    <thead>
      <tr>
        <th>Item</th>
        <th>Quantity</th>
        <th>Price</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($order->order_items as $order_item)
        <tr>
          <td>
            <table>
              <tbody>
                <tr>
                  <td padding="5" style="padding: 5px">
                    <img src="{{ $order_item->product->images }}" style="min-width: 60px; max-width: 60px">
                  </td>
                  <td style="font-size: 13px; padding: 5px">
                    {{ $order_item->product->title }}
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
          <td>{{ $order_item->quantity }}</td>
          <td>{{ \Illuminate\Support\Number::currency($order_item->price) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</x-mail::table>

<x-mail::panel>
  Thank you for doing business with us.
</x-mail::panel>

Thanks, <br>
{{ config('app.name') }}

</x-mail::message>
