package com.nihongomanabu.app

import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.os.Build
import androidx.core.app.NotificationCompat

class StreakReminderReceiver : BroadcastReceiver() {
    companion object {
        const val CHANNEL_ID = "nihongo_step_streak"
        const val PREFS_NAME = "nihongo_manabu_prefs"
        const val KEY_DUE_SRS = "due_srs_count"
    }

    override fun onReceive(context: Context, intent: Intent?) {
        val manager = context.getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            val channel = NotificationChannel(
                CHANNEL_ID,
                "Pengingat Belajar Nihongo Step",
                NotificationManager.IMPORTANCE_DEFAULT
            ).apply {
                description = "Pengingat harian pukul 19.00 agar streak dan kartu SRS terjaga."
            }
            manager.createNotificationChannel(channel)
        }

        val prefs = context.getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE)
        val dueCount = prefs.getInt(KEY_DUE_SRS, 0)
        val bodyText = if (dueCount > 0) {
            "Streak kamu hampir putus! Jangan lupa ulas $dueCount kartu SRS kamu hari ini di Nihongo Step."
        } else {
            "Streak kamu hampir putus! Jangan lupa ulas kartu SRS kamu hari ini di Nihongo Step."
        }

        val openIntent = Intent(context, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TOP
        }
        val piFlags = PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        val pendingIntent = PendingIntent.getActivity(context, 1001, openIntent, piFlags)

        val notification = NotificationCompat.Builder(context, CHANNEL_ID)
            .setSmallIcon(R.mipmap.ic_launcher)
            .setContentTitle("Nihongo Step · Pengingat Streak")
            .setContentText(bodyText)
            .setStyle(NotificationCompat.BigTextStyle().bigText(bodyText))
            .setAutoCancel(true)
            .setContentIntent(pendingIntent)
            .build()

        manager.notify(1900, notification)
    }
}
