package com.mazaya.express

import android.app.NotificationChannel
import android.app.NotificationManager
import android.os.Build
import android.os.Bundle
import io.flutter.embedding.android.FlutterActivity

class MainActivity : FlutterActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        createOrderChannel()
    }

    /**
     * Branded channel for order-status pushes. The server sends
     * channel_id = "mazaya_orders" (see App\Support\PushNotifier), so the
     * channel must exist before the first push lands, otherwise Android would
     * fall back to a generic "Miscellaneous" channel.
     */
    private fun createOrderChannel() {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.O) return
        val channel = NotificationChannel(
            ORDER_CHANNEL_ID,
            "Mazaya Orders",
            NotificationManager.IMPORTANCE_HIGH,
        ).apply {
            description = "Order status updates and delivery alerts"
            enableLights(true)
            lightColor = 0xFF1B4332.toInt()
            enableVibration(true)
        }
        getSystemService(NotificationManager::class.java)?.createNotificationChannel(channel)
    }

    private companion object {
        const val ORDER_CHANNEL_ID = "mazaya_orders"
    }
}
