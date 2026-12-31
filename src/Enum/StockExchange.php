<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * Where shares are quoted, by the city: what says on which days and at which
 * hours a market's asset really trades, whatever broker trades it around the
 * clock. Its value is its code in ISO 10383, the one the calendars of
 * exchanges know it by.
 *
 * The exchanges of one country keeping the same days and hours are one: New
 * York for the Nasdaq too, Shanghai for Shenzhen, Bombay for India's other
 * one.
 *
 * MIRROR: Python's `exchange_calendars`, which the trader reads the days and
 * hours from (`trader.market_hours`): each of these is one of its calendars.
 */
enum StockExchange: string
{
    case Amsterdam = 'XAMS';
    case Astana = 'AIXK';
    case Athens = 'ASEX';
    case Bangkok = 'XBKK';
    case Belgrade = 'XBEL';
    case Bermuda = 'XBDA';
    case Bogota = 'XBOG';
    case Bombay = 'XBOM';
    case Bratislava = 'XBRA';
    case Brussels = 'XBRU';
    case Bucharest = 'XBSE';
    case Budapest = 'XBUD';
    case BuenosAires = 'XBUE';
    case Copenhagen = 'XCSE';
    case Dubai = 'XDFM';
    case Dublin = 'XDUB';
    case Dusseldorf = 'XDUS';
    case Frankfurt = 'XFRA';
    case Hamburg = 'XHAM';
    case Helsinki = 'XHEL';
    case HongKong = 'XHKG';
    case Istanbul = 'XIST';
    case Jakarta = 'XIDX';
    case Johannesburg = 'XJSE';
    case Karachi = 'XKAR';
    case KualaLumpur = 'XKLS';
    case Lima = 'XLIM';
    case Lisbon = 'XLIS';
    case Ljubljana = 'XLJU';
    case London = 'XLON';
    case Luxembourg = 'XLUX';
    case Madrid = 'XMAD';
    case Manila = 'XPHS';
    case Mexico = 'XMEX';
    case Milan = 'XMIL';
    case Moscow = 'XMOS';
    case NewYork = 'XNYS';
    case Nicosia = 'XCYS';
    case Oslo = 'XOSL';
    case Paris = 'XPAR';
    case Prague = 'XPRA';
    case Reykjavik = 'XICE';
    case Riga = 'XRIS';
    case Riyadh = 'XSAU';
    case Santiago = 'XSGO';
    case SaoPaulo = 'BVMF';
    case Seoul = 'XKRX';
    case Shanghai = 'XSHG';
    case Singapore = 'XSES';
    case Stockholm = 'XSTO';
    case Stuttgart = 'XSTU';
    case Sydney = 'XASX';
    case Taipei = 'XTAI';
    case Tallinn = 'XTAL';
    case TelAviv = 'XTAE';
    case Tokyo = 'XTKS';
    case Toronto = 'XTSE';
    case Vienna = 'XWBO';
    case Vilnius = 'XLIT';
    case Warsaw = 'XWAR';
    case Wellington = 'XNZE';
    /** Germany's electronic one, where its large companies trade the most. */
    case Xetra = 'XETR';
    case Zagreb = 'XZAG';
    case Zurich = 'XSWX';
}
